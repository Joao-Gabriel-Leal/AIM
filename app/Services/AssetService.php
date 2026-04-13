<?php

namespace App\Services;

use App\Models\Asset;
use App\Models\AssetMovement;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Support\Str;

class AssetService
{
    public function create(Sector $sector, array $data, User $actor): Asset
    {
        $asset = $sector->assets()->create([
            ...$data,
            'qr_code_value' => $data['qr_code_value'] ?? sprintf(
                '%s|%s|%s',
                $sector->slug,
                $data['patrimony_number'],
                Str::ulid()
            ),
        ]);

        $asset->movements()->create([
            'from_sector_id' => null,
            'to_sector_id' => $sector->id,
            'from_user_id' => null,
            'to_user_id' => $asset->responsible_user_id,
            'moved_by_id' => $actor->id,
            'moved_at' => now(),
            'notes' => 'Ativo cadastrado no sistema.',
        ]);

        return $asset;
    }

    public function move(Asset $asset, array $data, User $actor): AssetMovement
    {
        $previousSectorId = $asset->sector_id;
        $previousUserId = $asset->responsible_user_id;

        $asset->update([
            'sector_id' => $data['sector_id'] ?? $asset->sector_id,
            'responsible_user_id' => $data['responsible_user_id'] ?? $asset->responsible_user_id,
            'status' => $data['status'] ?? $asset->status,
            'delivered_at' => $data['delivered_at'] ?? $asset->delivered_at,
            'notes' => $data['notes'] ?? $asset->notes,
        ]);

        return $asset->movements()->create([
            'from_sector_id' => $previousSectorId,
            'to_sector_id' => $asset->sector_id,
            'from_user_id' => $previousUserId,
            'to_user_id' => $asset->responsible_user_id,
            'moved_by_id' => $actor->id,
            'moved_at' => now(),
            'notes' => $data['movement_notes'] ?? 'Movimentação registrada manualmente.',
        ]);
    }
}
