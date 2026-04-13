<?php

namespace App\Services;

use App\Models\LicenseAssignment;
use App\Models\SoftwareLicense;
use App\Models\User;
use Illuminate\Validation\ValidationException;

class LicenseService
{
    public function assign(SoftwareLicense $softwareLicense, array $data, User $actor): LicenseAssignment
    {
        if ($softwareLicense->seats_available <= 0) {
            throw ValidationException::withMessages([
                'software_license_id' => 'Não há licenças disponíveis para esta atribuição.',
            ]);
        }

        if (blank($data['user_id'] ?? null) && blank($data['asset_id'] ?? null)) {
            throw ValidationException::withMessages([
                'user_id' => 'Informe um usuário ou máquina para a licença.',
            ]);
        }

        return $softwareLicense->assignments()->create([
            ...$data,
            'assigned_by_id' => $actor->id,
            'started_at' => now(),
        ]);
    }

    public function release(LicenseAssignment $assignment): void
    {
        $assignment->update([
            'ended_at' => now(),
        ]);
    }
}
