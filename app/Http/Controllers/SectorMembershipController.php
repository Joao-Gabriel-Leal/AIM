<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSectorMembershipRequest;
use App\Models\Sector;
use App\Models\SectorMembership;
use Illuminate\Http\RedirectResponse;

class SectorMembershipController extends Controller
{
    public function store(StoreSectorMembershipRequest $request, Sector $sector): RedirectResponse
    {
        $sector->memberships()->updateOrCreate(
            ['user_id' => $request->integer('user_id')],
            ['role' => $request->enum('role', \App\Enums\SectorRole::class)],
        );

        return back()->with('status', 'Usuário vinculado ao setor.');
    }

    public function update(StoreSectorMembershipRequest $request, Sector $sector, SectorMembership $membership): RedirectResponse
    {
        $membership->update([
            'role' => $request->enum('role', \App\Enums\SectorRole::class),
        ]);

        return back()->with('status', 'Permissão atualizada.');
    }

    public function destroy(Sector $sector, SectorMembership $membership): RedirectResponse
    {
        $this->authorize('manageMembers', $sector);
        $membership->delete();

        return back()->with('status', 'Usuário removido do setor.');
    }
}
