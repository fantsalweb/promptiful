<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Analítica anónima de visitantes públicos, tiempos de retorno, uso del generador y conversiones a registro.
 * Solo registra eventos detallados si el visitante aceptó cookies de analítica (pf_consent = analytics).
 */
class VisitorAnalyticsModel extends Model
{
    protected $table         = 'visitor_profiles';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'visitor_id', 'first_seen_at', 'last_seen_at', 'visits_count',
        'pageviews_count', 'questions_count', 'prompts_count', 'last_return_seconds',
        'device_type', 'referrer_host', 'utm_source', 'utm_campaign', 'converted_user_id',
        'converted_at', 'converted_visit_num', 'converted_after_trial',
    ];

    /** Registra una vista de página (/) o (/app) para Nivel 2 (solo con consentimiento expreso y cookie pf_aid). */
    public function recordPageview(string $analyticsId, string $path, string $deviceType, string $referrerHost, string $utmSource = '', string $utmCampaign = ''): void
    {
        $nowStr  = date('Y-m-d H:i:s');
        $nowTs   = time();
        $profile = $this->where('visitor_id', $analyticsId)->first();

        $returnSeconds = null;

        if (! is_array($profile)) {
            $this->insert([
                'visitor_id'      => $analyticsId,
                'first_seen_at'   => $nowStr,
                'last_seen_at'    => $nowStr,
                'visits_count'    => 1,
                'pageviews_count' => 1,
                'device_type'     => $deviceType,
                'referrer_host'   => $referrerHost,
                'utm_source'      => $utmSource,
                'utm_campaign'    => $utmCampaign,
            ]);
        } else {
            $lastTs    = strtotime((string) $profile['last_seen_at']) ?: $nowTs;
            $diff      = max(0, $nowTs - $lastTs);
            $newVisit  = $diff >= 1800; // Nueva visita si pasaron al menos 30 minutos
            $update    = [
                'last_seen_at'    => $nowStr,
                'pageviews_count' => ((int) $profile['pageviews_count']) + 1,
                'device_type'     => $deviceType,
            ];
            if ($newVisit) {
                $returnSeconds                 = $diff;
                $update['visits_count']        = ((int) $profile['visits_count']) + 1;
                $update['last_return_seconds'] = $diff;
            }
            if (($profile['referrer_host'] ?? 'directo') === 'directo' && $referrerHost !== 'directo') {
                $update['referrer_host'] = $referrerHost;
            }
            if (($profile['utm_source'] ?? '') === '' && $utmSource !== '') {
                $update['utm_source']   = $utmSource;
                $update['utm_campaign'] = $utmCampaign;
            }
            $this->update($profile['id'], $update);
        }

        $this->db->table('visitor_visits')->insert([
            'visitor_id'     => $analyticsId,
            'event_type'     => 'pageview',
            'path'           => mb_substr($path, 0, 64),
            'category'       => null,
            'return_seconds' => $returnSeconds,
            'created_at'     => $nowStr,
        ]);
    }

    /** Desvincula el identificador `pf_aid` del dispositivo cuando el usuario retira su consentimiento analítico. */
    public function revokeAnalyticsId(string $analyticsId): void
    {
        $anonId = 'rev_' . substr(hash('sha256', $analyticsId . '|' . microtime(true)), 0, 24);
        $this->db->table($this->table)
            ->where('visitor_id', $analyticsId)
            ->update(['visitor_id' => $anonId]);

        $this->db->table('visitor_visits')
            ->where('visitor_id', $analyticsId)
            ->update(['visitor_id' => $anonId]);
    }

    /** Registra uso del generador (preguntas o prompt final + categoría). */
    public function recordGeneratorUse(string $visitorId, string $kind, ?string $category): void
    {
        $nowStr  = date('Y-m-d H:i:s');
        $profile = $this->where('visitor_id', $visitorId)->first();

        if (! is_array($profile)) {
            $this->insert([
                'visitor_id'      => $visitorId,
                'first_seen_at'   => $nowStr,
                'last_seen_at'    => $nowStr,
                'visits_count'    => 1,
                'pageviews_count' => 1,
                'questions_count' => $kind === 'questions' ? 1 : 0,
                'prompts_count'   => $kind === 'final' ? 1 : 0,
            ]);
        } else {
            $update = ['last_seen_at' => $nowStr];
            if ($kind === 'questions') {
                $update['questions_count'] = ((int) $profile['questions_count']) + 1;
            } elseif ($kind === 'final') {
                $update['prompts_count'] = ((int) $profile['prompts_count']) + 1;
            }
            $this->update($profile['id'], $update);
        }

        $this->db->table('visitor_visits')->insert([
            'visitor_id'     => $visitorId,
            'event_type'     => $kind === 'final' ? 'final' : 'questions',
            'path'           => '/api/generate',
            'category'       => $category !== null ? mb_substr($category, 0, 20) : null,
            'return_seconds' => null,
            'created_at'     => $nowStr,
        ]);
    }

    /** Marca la conversión de un visitante a usuario registrado, guardando si fue en 1.ª visita o sucesivas y si probó el generador. */
    public function recordRegistration(?string $visitorId, int $userId): void
    {
        $nowStr = date('Y-m-d H:i:s');
        $vid    = $visitorId ?? ('reg_' . $userId);
        $profile = $visitorId !== null ? $this->where('visitor_id', $visitorId)->first() : null;

        if (is_array($profile)) {
            $visitNum   = max(1, (int) $profile['visits_count']);
            $afterTrial = ((int) $profile['questions_count'] > 0 || (int) $profile['prompts_count'] > 0) ? 1 : 0;

            $this->update($profile['id'], [
                'last_seen_at'          => $nowStr,
                'converted_user_id'     => $userId,
                'converted_at'          => $nowStr,
                'converted_visit_num'   => $visitNum,
                'converted_after_trial' => $afterTrial,
            ]);
        } else {
            $this->insert([
                'visitor_id'            => $vid,
                'first_seen_at'         => $nowStr,
                'last_seen_at'          => $nowStr,
                'visits_count'          => 1,
                'pageviews_count'       => 1,
                'converted_user_id'     => $userId,
                'converted_at'          => $nowStr,
                'converted_visit_num'   => 1,
                'converted_after_trial' => 0,
            ]);
        }

        $this->db->table('visitor_visits')->insert([
            'visitor_id'     => $vid,
            'event_type'     => 'register',
            'path'           => '/api/auth/register',
            'category'       => null,
            'return_seconds' => null,
            'created_at'     => $nowStr,
        ]);
    }

    /** Cuenta registros recientes en las últimas 24 horas (o desde una fecha dada) para el aviso en el header de superadmin. */
    public function countRecentConversions(?string $since = null): int
    {
        $cutoff = $since ?: date('Y-m-d H:i:s', time() - 86400);

        return $this->where('converted_at IS NOT NULL', null, false)
            ->where('converted_at >=', $cutoff)
            ->countAllResults();
    }

    /** Devuelve todas las métricas agregadas y listados para el panel /admin/analytics según el rango ('today'|'7d'|'30d'|'all'). */
    public function dashboard(string $range = '30d'): array
    {
        $since = match ($range) {
            'today' => date('Y-m-d 00:00:00'),
            '7d'    => date('Y-m-d H:i:s', time() - 7 * 86400),
            '30d'   => date('Y-m-d H:i:s', time() - 30 * 86400),
            default => null,
        };

        $profilesQ = $this->db->table('visitor_profiles');
        if ($since !== null) {
            $profilesQ->where('last_seen_at >=', $since);
        }
        $profiles = $profilesQ->orderBy('last_seen_at', 'DESC')->get()->getResultArray();

        $totalVisitors  = count($profiles);
        $returningCount = 0;
        $usedGenCount   = 0;
        $totalPrompts   = 0;
        $returnSamples  = [];

        $convTotal      = 0;
        $convFirstVisit = 0;
        $convReturning  = 0;
        $convAfterTrial = 0;
        $convDirect     = 0;

        $devices   = [];
        $referrers = [];

        foreach ($profiles as $p) {
            $visits  = (int) ($p['visits_count'] ?? 1);
            $prompts = (int) ($p['prompts_count'] ?? 0);
            $quests  = (int) ($p['questions_count'] ?? 0);
            $totalPrompts += $prompts;

            if ($visits > 1) {
                $returningCount++;
            }
            if ($prompts > 0 || $quests > 0) {
                $usedGenCount++;
            }
            if ($p['last_return_seconds'] !== null) {
                $returnSamples[] = (int) $p['last_return_seconds'];
            }

            $dev = (string) ($p['device_type'] ?? 'desktop');
            $devices[$dev] = ($devices[$dev] ?? 0) + 1;

            $ref = (string) ($p['referrer_host'] ?? 'directo');
            $referrers[$ref] = ($referrers[$ref] ?? 0) + 1;

            if (! empty($p['converted_at'])) {
                $convTotal++;
                if ((int) ($p['converted_visit_num'] ?? 1) <= 1) {
                    $convFirstVisit++;
                } else {
                    $convReturning++;
                }
                if (! empty($p['converted_after_trial'])) {
                    $convAfterTrial++;
                } else {
                    $convDirect++;
                }
            }
        }

        $avgReturnSeconds = $returnSamples !== [] ? (int) round(array_sum($returnSamples) / count($returnSamples)) : null;

        // Desglose por categoría en visitor_visits
        $catQ = $this->db->table('visitor_visits')
            ->select('category, COUNT(*) as total')
            ->where('event_type', 'final')
            ->where('category IS NOT NULL', null, false);
        if ($since !== null) {
            $catQ->where('created_at >=', $since);
        }
        $catRows = $catQ->groupBy('category')->orderBy('total', 'DESC')->get()->getResultArray();

        // Últimos registros con su recorrido (join con users)
        $convQ = $this->db->table('visitor_profiles vp')
            ->select('vp.*, u.email')
            ->join('users u', 'u.id = vp.converted_user_id', 'left')
            ->where('vp.converted_at IS NOT NULL', null, false);
        if ($since !== null) {
            $convQ->where('vp.converted_at >=', $since);
        }
        $recentConversions = $convQ->orderBy('vp.converted_at', 'DESC')->limit(20)->get()->getResultArray();

        arsort($referrers);

        return [
            'kpis' => [
                'totalVisitors'    => $totalVisitors,
                'returningCount'   => $returningCount,
                'returnRate'       => $totalVisitors > 0 ? round(($returningCount / $totalVisitors) * 100, 1) : 0.0,
                'avgReturnSeconds' => $avgReturnSeconds,
                'usedGenCount'     => $usedGenCount,
                'usedGenRate'      => $totalVisitors > 0 ? round(($usedGenCount / $totalVisitors) * 100, 1) : 0.0,
                'totalPrompts'     => $totalPrompts,
                'convTotal'        => $convTotal,
                'convRate'         => $totalVisitors > 0 ? round(($convTotal / $totalVisitors) * 100, 1) : 0.0,
                'convFirstVisit'   => $convFirstVisit,
                'convReturning'    => $convReturning,
                'convAfterTrial'   => $convAfterTrial,
                'convDirect'       => $convDirect,
            ],
            'categories'        => $catRows,
            'devices'           => $devices,
            'referrers'         => array_slice($referrers, 0, 8, true),
            'recentConversions' => $recentConversions,
            'recentVisitors'    => array_slice($profiles, 0, 25),
        ];
    }
}
