<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AnalyticsAid;
use App\Libraries\DeepSeekClient;
use App\Libraries\PromptRules;
use App\Libraries\TrialQuota;
use App\Libraries\Visitor;
use App\Models\ApiCallModel;
use App\Models\DailyAnalyticsModel;
use App\Models\VisitorAnalyticsModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Promptiful;

/** POST /api/generate: conversación con DeepSeek (preguntas o prompt final). Sustituye al antiguo api.php. */
class Generate extends BaseController
{
    public function index(): ResponseInterface
    {
        $cfg = config(Promptiful::class);
        if ($cfg->deepseekApiKey === '') {
            return $this->fail('Falta configurar la API key de DeepSeek (promptiful.deepseekApiKey en .env).', 500, 'not_configured');
        }

        $input = $this->request->getJSON(true);
        if (! is_array($input) || ! isset($input['messages']) || ! is_array($input['messages'])) {
            return $this->fail('Petición no válida.', 400);
        }

        // Identificación anónima y límite de peticiones por visitante
        $visitor = new Visitor($this->request, $this->response, $cfg);
        $vid     = $visitor->ensure();
        $ipHash  = $visitor->ipHash();
        $key     = 'gen_' . substr($vid, 0, 16) . '_' . substr($ipHash, 0, 16);
        if (! service('throttler')->check($key, $cfg->rateLimitRequests, $cfg->rateLimitWindow)) {
            return $this->fail('Has hecho demasiadas peticiones. Espera unos minutos e inténtalo de nuevo.', 429, 'rate_limited');
        }

        // El cliente solo puede enviar mensajes de usuario y de asistente (nunca «system»)
        $history = [];
        foreach ($input['messages'] as $m) {
            if (! is_array($m) || ! isset($m['role'], $m['content']) || ! is_string($m['content'])) {
                continue;
            }
            if (! in_array($m['role'], ['user', 'assistant'], true)) {
                continue;
            }
            $history[] = ['role' => $m['role'], 'content' => mb_substr($m['content'], 0, $cfg->maxCharsMessage)];
        }
        if ($history === [] || count($history) > $cfg->maxMessages || end($history)['role'] !== 'user') {
            return $this->fail('Historial no válido.', 400);
        }

        // Prueba gratuita
        $quota = new TrialQuota($cfg);
        $state = $quota->status($vid, $ipHash);
        if ($state['blocked']) {
            return $this->fail(
                'Has usado las ' . $state['limit'] . ' consultas de prueba gratuitas. El registro, con más consultas al mes y un historial más amplio, estará disponible muy pronto.',
                429,
                'trial_exhausted',
                $state,
            );
        }

        // Tope global de gasto diario
        $calls = new ApiCallModel();
        if ($cfg->dailyBudgetEur > 0 && $calls->spentToday() >= $cfg->dailyBudgetEur) {
            return $this->fail('Hoy se ha alcanzado el límite de uso gratuito. Vuelve mañana.', 503, 'budget_exhausted', $state);
        }

        // Rondas de preguntas: el servidor también aplica el máximo
        $rounds = 0;
        foreach ($history as $m) {
            $j = $m['role'] === 'assistant' ? json_decode($m['content'], true) : null;
            if (is_array($j) && ($j['type'] ?? '') === 'questions') {
                $rounds++;
            }
        }
        $forceFinal = ! empty($input['force_final']) || $rounds >= $cfg->maxQuestionRounds;

        $forcedCat = isset($input['categoria']) && is_string($input['categoria']) ? trim($input['categoria']) : null;
        if ($forcedCat !== null && PromptRules::isValidCategory($forcedCat)) {
            $forcedCat = PromptRules::canonicalCategory($forcedCat);
        } else {
            $forcedCat = null;
        }
        $forcedMod = ($forcedCat === 'audio_music' && isset($input['modalidad']) && is_string($input['modalidad']))
            ? strtolower(trim($input['modalidad']))
            : null;

        $result = (new DeepSeekClient($cfg))->chat(array_merge(
            [['role' => 'system', 'content' => PromptRules::systemPrompt($forceFinal, $forcedCat, $forcedMod)]],
            $history,
        ));

        $cost = ($result['tokensIn'] * $cfg->priceInputPer1M + $result['tokensOut'] * $cfg->priceOutputPer1M) / 1_000_000;
        $log  = fn (string $kind, ?string $type) => $calls->insert([
            'visitor_id' => $vid, 'ip_hash' => $ipHash, 'kind' => $kind, 'output_type' => $type,
            'tokens_in' => $result['tokensIn'], 'tokens_out' => $result['tokensOut'],
            'cost_eur' => $cost, 'http_status' => $result['status'],
        ]);

        if (! $result['ok']) {
            $log('error', null);

            return $this->fail('El servicio de IA no ha respondido correctamente. Inténtalo de nuevo.', 502, 'upstream_error');
        }

        $parsedJson = PromptRules::decodeJson($result['content']);
        $normalized = PromptRules::normalize($parsedJson, $forceFinal, $forcedCat, $forcedMod);
        if ($normalized === null) {
            $log('error', null);
            log_message('error', '[Promptiful] Salida inesperada del modelo: ' . substr($result['content'], 0, 500));

            return $this->fail('La IA devolvió una respuesta inesperada. Vuelve a intentarlo.', 502, 'bad_output');
        }

        if ($normalized['type'] === 'final') {
            $cat = $normalized['prompt']['tipo_salida'] ?? $normalized['categoria'] ?? 'texto';
            $log('final', $cat);
            $quota->record($vid, $ipHash);                    // una consulta = un prompt final generado
            $state = $quota->status($vid, $ipHash);
        } else {
            $cat = $normalized['categoria'] ?? null;
            $log('questions', $cat);
        }

        // Nivel 1: conteo agregado por modalidad
        (new DailyAnalyticsModel())->recordGenerator($normalized['type'], $cat);

        // Nivel 2: solo con consentimiento expreso y usando pf_aid (nunca pf_vid)
        $aid = (new AnalyticsAid($this->request, $this->response))->id();
        if ($aid !== null) {
            (new VisitorAnalyticsModel())->recordGeneratorUse($aid, $normalized['type'], $cat);
        }

        return $this->response->setJSON(['ok' => true, 'data' => $normalized, 'raw' => $result['content'], 'quota' => $state]);
    }

    /** @param array<string,mixed>|null $quota */
    private function fail(string $message, int $status, string $code = 'error', ?array $quota = null): ResponseInterface
    {
        $body = ['ok' => false, 'error' => $message, 'code' => $code];
        if ($quota !== null) {
            $body['quota'] = $quota;
        }

        return $this->response->setStatusCode($status)->setJSON($body);
    }
}
