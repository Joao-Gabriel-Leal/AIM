<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\AssetCategory;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;

class AssetCategoryController extends Controller
{
    public function store(StoreCategoryRequest $request, Sector $sector): RedirectResponse
    {
        $sector->assetCategories()->create($request->safe()->only(['name', 'description']));

        return back()->with('status', 'Categoria de patrimônio criada.');
    }

    public function update(StoreCategoryRequest $request, Sector $sector, AssetCategory $assetCategory): RedirectResponse
    {
        $assetCategory->update($request->safe()->only(['name', 'description']));

        return back()->with('status', 'Categoria de patrimônio atualizada.');
    }

    public function destroy(Sector $sector, AssetCategory $assetCategory): RedirectResponse
    {
        $this->authorize('manageSettings', $sector);
        $assetCategory->delete();

        return back()->with('status', 'Categoria de patrimônio removida.');
    }
}
