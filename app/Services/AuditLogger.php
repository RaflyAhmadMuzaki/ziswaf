<?php

namespace App\Services;

use App\Models\AuditLog;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AuditLogger
{
    public function log(
        string $actorPseudonym,
        string $actorRole,
        string $aksi,
        string $resourceType,
        string|int|null $resourceId = null
    ): AuditLog {
        // ETHICS: Menolak pseudonim yang berbentuk email agar log audit tidak pernah menyimpan data pribadi plaintext (larangan tajassus).
        if (str_contains($actorPseudonym, '@')) {
            throw new InvalidArgumentException('Audit log actor_pseudonym must not contain plaintext email.');
        }

        $normalizedResourceId = $resourceId !== null ? (string) $resourceId : null;

        // ETHICS: DB transaction + lockForUpdate mencegah race condition antar transaksi saat merangkai prev_hash untuk bukti amanah (QS An-Nisa:58 [VERIFIKASI TIM]).
        return DB::transaction(function () use ($actorPseudonym, $actorRole, $aksi, $resourceType, $normalizedResourceId): AuditLog {
            $last = AuditLog::query()
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            $prevHash = $last?->hash;
            $createdAt = CarbonImmutable::now('UTC')->format('Y-m-d H:i:s');
            $hash = self::computeHash(
                $prevHash,
                $actorPseudonym,
                $actorRole,
                $aksi,
                $resourceType,
                $normalizedResourceId,
                $createdAt
            );

            return AuditLog::create([
                'actor_pseudonym' => $actorPseudonym,
                'actor_role' => $actorRole,
                'aksi' => $aksi,
                'resource_type' => $resourceType,
                'resource_id' => $normalizedResourceId,
                'created_at' => $createdAt,
                'prev_hash' => $prevHash,
                'hash' => $hash,
            ]);
        });
    }

    public function verifyChain(): ?AuditLog
    {
        $expectedPrevHash = null;

        foreach (AuditLog::query()->orderBy('id')->cursor() as $entry) {
            if ($entry->prev_hash !== $expectedPrevHash) {
                return $entry;
            }

            $createdAt = $entry->created_at?->utc()->format('Y-m-d H:i:s') ?? '';
            $expectedHash = self::computeHash(
                $entry->prev_hash,
                $entry->actor_pseudonym,
                $entry->actor_role,
                $entry->aksi,
                $entry->resource_type,
                $entry->resource_id,
                $createdAt
            );

            if (! hash_equals($expectedHash, (string) $entry->hash)) {
                return $entry;
            }

            $expectedPrevHash = $entry->hash;
        }

        return null;
    }

    public static function computeHash(
        ?string $prevHash,
        string $actorPseudonym,
        string $actorRole,
        string $aksi,
        string $resourceType,
        ?string $resourceId,
        string $createdAt
    ): string {
        $canonical = implode('|', [
            $prevHash ?? '',
            $actorPseudonym,
            $actorRole,
            $aksi,
            $resourceType,
            $resourceId ?? '',
            $createdAt,
        ]);

        return hash('sha256', $canonical);
    }
}
