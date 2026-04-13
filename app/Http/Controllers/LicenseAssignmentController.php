<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLicenseAssignmentRequest;
use App\Models\LicenseAssignment;
use App\Models\Sector;
use App\Models\SoftwareLicense;
use App\Services\LicenseService;
use Illuminate\Http\RedirectResponse;

class LicenseAssignmentController extends Controller
{
    public function store(StoreLicenseAssignmentRequest $request, Sector $sector, SoftwareLicense $softwareLicense, LicenseService $licenseService): RedirectResponse
    {
        $licenseService->assign($softwareLicense, $request->validated(), $request->user());

        return back()->with('status', 'Licença atribuída.');
    }

    public function destroy(Sector $sector, LicenseAssignment $assignment, LicenseService $licenseService): RedirectResponse
    {
        $this->authorize('assign', $assignment->softwareLicense);
        $licenseService->release($assignment);

        return back()->with('status', 'Licença liberada.');
    }
}
