<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSoftwareLicenseRequest;
use App\Models\SoftwareLicense;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SoftwareLicenseController extends Controller
{
    public function index(Sector $sector): View
    {
        $this->authorize('viewAny', [SoftwareLicense::class, $sector]);

        return view('licenses.index', [
            'sector' => $sector,
            'licenses' => $sector->softwareLicenses()
                ->with(['assignments.user', 'assignments.asset'])
                ->latest()
                ->paginate(18),
            'users' => $sector->users()->orderBy('name')->get(['users.id', 'users.name']),
            'assets' => $sector->assets()->orderBy('name')->get(['id', 'name', 'patrimony_number']),
        ]);
    }

    public function store(StoreSoftwareLicenseRequest $request, Sector $sector): RedirectResponse
    {
        $sector->softwareLicenses()->create($request->validated());

        return back()->with('status', 'Licença cadastrada.');
    }

    public function update(StoreSoftwareLicenseRequest $request, Sector $sector, SoftwareLicense $softwareLicense): RedirectResponse
    {
        $softwareLicense->update($request->validated());

        return back()->with('status', 'Licença atualizada.');
    }
}
