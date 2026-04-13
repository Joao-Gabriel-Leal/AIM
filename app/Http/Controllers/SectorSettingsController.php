<?php

namespace App\Http\Controllers;

use App\Enums\TicketPriority;
use App\Http\Requests\UpdateSectorSettingsRequest;
use App\Models\Sector;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SectorSettingsController extends Controller
{
    public function show(Sector $sector): View
    {
        $this->authorize('manageSettings', $sector);

        return view('sectors.settings', [
            'sector' => $sector->load([
                'slas',
                'memberships.user',
                'ticketCategories',
                'assetCategories',
                'knowledgeCategories',
            ]),
            'priorities' => TicketPriority::cases(),
            'allUsers' => User::query()->orderBy('name')->get(['id', 'name', 'email', 'job_title']),
        ]);
    }

    public function update(UpdateSectorSettingsRequest $request, Sector $sector): RedirectResponse
    {
        foreach (TicketPriority::cases() as $priority) {
            $sector->slas()->updateOrCreate(
                ['priority' => $priority->value],
                [
                    'first_response_minutes' => $request->integer("sla.{$priority->value}.first_response_minutes"),
                    'resolution_minutes' => $request->integer("sla.{$priority->value}.resolution_minutes"),
                ],
            );
        }

        return back()->with('status', 'SLA do setor atualizado.');
    }
}
