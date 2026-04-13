<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSectorRequest;
use App\Models\Sector;
use App\Services\DashboardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SectorController extends Controller
{
    public function show(Sector $sector, DashboardService $dashboardService): View
    {
        $this->authorize('view', $sector);

        return view('sectors.show', [
            'sector' => $sector->loadCount(['tickets', 'assets', 'softwareLicenses']),
            'overview' => $dashboardService->forSector($sector),
        ]);
    }

    public function store(StoreSectorRequest $request): RedirectResponse
    {
        $name = $request->string('name')->toString();
        $description = $request->string('description')->toString();
        $slug = Str::slug($name);
        $baseSlug = $slug;
        $counter = 1;

        while (Sector::query()->where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $sector = Sector::query()->create([
            'name' => $name,
            'slug' => $slug,
            'description' => $description,
            'accent_color' => $request->input('accent_color', '#2563eb'),
            'is_active' => true,
        ]);

        return redirect()
            ->route('sectors.show', $sector)
            ->with('status', 'Setor criado com sucesso.');
    }
}
