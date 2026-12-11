<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Historial de prompts de un visitante anónimo (`visitor_id`) o usuario registrado (`user_id`).
 * Las fechas son marcas de tiempo (enteros) y se gestionan a mano: renombrar o marcar favorito no cambia «updated».
 */
class HistoryModel extends Model
{
    protected $table         = 'history_entries';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['public_id', 'visitor_id', 'user_id', 'title', 'request', 'prompt', 'type', 'fuentes', 'fav', 'messages', 'created_at', 'updated_at'];

    /** @return list<array<string,mixed>> sin los mensajes de contexto, del más reciente al más antiguo */
    public function listFor(string $visitorId): array
    {
        return $this->listForOwner(null, $visitorId);
    }

    /** @return list<array<string,mixed>> */
    public function listForOwner(?int $userId, ?string $visitorId): array
    {
        if (! $this->hasOwner($userId, $visitorId)) {
            return [];
        }

        $q = $this->scopeOwner($this, $userId, $visitorId);
        $rows = $q->orderBy('updated_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        return array_map([$this, 'publicItem'], $rows);
    }

    /** @return array<string,mixed>|null con los mensajes incluidos */
    public function getFor(string $visitorId, string $publicId): ?array
    {
        return $this->getForOwner(null, $visitorId, $publicId);
    }

    /** @return array<string,mixed>|null */
    public function getForOwner(?int $userId, ?string $visitorId, string $publicId): ?array
    {
        if (! $this->hasOwner($userId, $visitorId)) {
            return null;
        }

        $row = $this->scopeOwner($this, $userId, $visitorId)
            ->where('public_id', $publicId)
            ->first();
        if ($row === null) {
            return null;
        }
        $item             = $this->publicItem($row);
        $item['messages'] = json_decode((string) $row['messages'], true) ?: [];

        return $item;
    }

    /** @param list<array{role:string,content:string}> $messages */
    public function addFor(string $visitorId, string $request, string $prompt, string $type, bool $fuentes, array $messages, int $max): string
    {
        return $this->addForOwner(null, $visitorId, $request, $prompt, $type, $fuentes, $messages, $max);
    }

    /** @param list<array{role:string,content:string}> $messages */
    public function addForOwner(?int $userId, ?string $visitorId, string $request, string $prompt, string $type, bool $fuentes, array $messages, int $max): string
    {
        if ($max <= 0 || ! $this->hasOwner($userId, $visitorId)) {
            return '';
        }

        $now      = time();
        $publicId = bin2hex(random_bytes(6));
        $this->insert([
            'public_id'  => $publicId,
            'visitor_id' => $visitorId ?? '',
            'user_id'    => $userId !== null && $userId > 0 ? $userId : null,
            'title'      => mb_substr($request, 0, 60),
            'request'    => $request,
            'prompt'     => $prompt,
            'type'       => $type,
            'fuentes'    => $fuentes ? 1 : 0,
            'fav'        => 0,
            'messages'   => json_encode($messages, JSON_UNESCAPED_UNICODE),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->pruneOwner($userId, $visitorId, $max);

        return $publicId;
    }

    /**
     * Asocia al usuario autenticado los prompts anónimos previos del mismo navegador (`pf_vid`)
     * y aplica el límite máximo de historial del usuario.
     */
    public function claimVisitorHistory(string $visitorId, int $userId, int $userMax): void
    {
        if ($visitorId === '' || $userId <= 0) {
            return;
        }

        $this->where('visitor_id', $visitorId)
            ->where('user_id IS NULL', null, false)
            ->set(['user_id' => $userId])
            ->update();

        if ($userMax > 0) {
            $this->pruneOwner($userId, null, $userMax);
        }
    }

    /** Descarta los más antiguos que no sean favoritos hasta respetar el máximo. */
    private function pruneOwner(?int $userId, ?string $visitorId, int $max): void
    {
        if ($max <= 0) {
            return;
        }

        $count = $this->scopeOwner($this, $userId, $visitorId)->countAllResults();
        if ($count <= $max) {
            return;
        }
        $old = $this->scopeOwner($this, $userId, $visitorId)
            ->where('fav', 0)
            ->orderBy('created_at', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll($count - $max);

        foreach ($old as $row) {
            $this->delete($row['id']);
        }
    }

    /** @param array<string,mixed> $changes columnas ya validadas */
    public function updateFor(string $visitorId, string $publicId, array $changes): bool
    {
        return $this->updateForOwner(null, $visitorId, $publicId, $changes);
    }

    /** @param array<string,mixed> $changes columnas ya validadas */
    public function updateForOwner(?int $userId, ?string $visitorId, string $publicId, array $changes): bool
    {
        if (! $this->hasOwner($userId, $visitorId)) {
            return false;
        }

        $row = $this->scopeOwner($this, $userId, $visitorId)
            ->where('public_id', $publicId)
            ->first();
        if ($row === null) {
            return false;
        }
        if ($changes !== []) {
            $this->update($row['id'], $changes);
        }

        return true;
    }

    public function deleteFor(string $visitorId, string $publicId): void
    {
        $this->deleteForOwner(null, $visitorId, $publicId);
    }

    public function deleteForOwner(?int $userId, ?string $visitorId, string $publicId): void
    {
        if (! $this->hasOwner($userId, $visitorId)) {
            return;
        }

        $this->scopeOwner($this, $userId, $visitorId)
            ->where('public_id', $publicId)
            ->delete();
    }

    public function clearFor(string $visitorId): void
    {
        $this->clearForOwner(null, $visitorId);
    }

    public function clearForOwner(?int $userId, ?string $visitorId): void
    {
        if (! $this->hasOwner($userId, $visitorId)) {
            return;
        }

        $this->scopeOwner($this, $userId, $visitorId)->delete();
    }

    private function hasOwner(?int $userId, ?string $visitorId): bool
    {
        return ($userId !== null && $userId > 0) || ($visitorId !== null && $visitorId !== '');
    }

    private function scopeOwner(self $model, ?int $userId, ?string $visitorId): self
    {
        if ($userId !== null && $userId > 0) {
            return $model->where('user_id', $userId);
        }

        return $model->where('visitor_id', (string) $visitorId)->where('user_id IS NULL', null, false);
    }

    /** @param array<string,mixed> $row */
    private function publicItem(array $row): array
    {
        return [
            'id'      => $row['public_id'],
            'title'   => $row['title'],
            'request' => $row['request'],
            'prompt'  => $row['prompt'],
            'type'    => $row['type'],
            'fav'     => (bool) $row['fav'],
            'fuentes' => (bool) $row['fuentes'],
            'created' => (int) $row['created_at'],
            'updated' => (int) $row['updated_at'],
        ];
    }
}
