<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\KnowledgeCategory;
use App\Models\Sector;
use Illuminate\Http\RedirectResponse;

class KnowledgeCategoryController extends Controller
{
    public function store(StoreCategoryRequest $request, Sector $sector): RedirectResponse
    {
        $sector->knowledgeCategories()->create($request->safe()->only(['name', 'description']));

        return back()->with('status', 'Categoria da base de conhecimento criada.');
    }

    public function update(StoreCategoryRequest $request, Sector $sector, KnowledgeCategory $knowledgeCategory): RedirectResponse
    {
        $knowledgeCategory->update($request->safe()->only(['name', 'description']));

        return back()->with('status', 'Categoria da base de conhecimento atualizada.');
    }

    public function destroy(Sector $sector, KnowledgeCategory $knowledgeCategory): RedirectResponse
    {
        $this->authorize('manageSettings', $sector);
        $knowledgeCategory->delete();

        return back()->with('status', 'Categoria da base de conhecimento removida.');
    }
}
