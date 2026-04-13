<?php

namespace App\Http\Controllers;

use App\Http\Requests\MoveAssetRequest;
use App\Models\Asset;
use App\Models\Sector;
use App\Services\AssetService;
use Illuminate\Http\RedirectResponse;

class AssetMovementController extends Controller
{
    public function store(MoveAssetRequest $request, Sector $sector, Asset $asset, AssetService $assetService): RedirectResponse
    {
        $assetService->move($asset, $request->validated(), $request->user());

        return back()->with('status', 'Movimentação registrada.');
    }
}
