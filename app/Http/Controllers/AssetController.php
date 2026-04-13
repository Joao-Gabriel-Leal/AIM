<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveAssetRequest;
use App\Http\Requests\StoreAssetRequest;
use App\Models\Asset;
use App\Models\Sector;
use App\Services\AssetService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request, Sector $sector): View
    {
        $this->authorize('viewAny', [Asset::class, $sector]);

        return view('assets.index', [
            'sector' => $sector->load('assetCategories'),
            'assets' => $sector->assets()
                ->with(['category', 'responsibleUser', 'movements.toUser', 'movements.toSector'])
                ->latest()
                ->paginate(18),
            'users' => $sector->users()->orderBy('name')->get(['users.id', 'users.name']),
            'availableSectors' => $request->user()->is_super_admin
                ? Sector::query()->orderBy('name')->get(['id', 'name'])
                : $request->user()->sectors()->orderBy('name')->get(['sectors.id', 'sectors.name']),
        ]);
    }

    public function store(StoreAssetRequest $request, Sector $sector, AssetService $assetService): RedirectResponse
    {
        $assetService->create($sector, $request->validated(), $request->user());

        return back()->with('status', 'Ativo cadastrado.');
    }

    public function update(MoveAssetRequest $request, Sector $sector, Asset $asset): RedirectResponse
    {
        $this->authorize('update', $asset);
        $asset->update($request->validated());

        return back()->with('status', 'Ativo atualizado.');
    }
}
