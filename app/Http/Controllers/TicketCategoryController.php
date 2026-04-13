<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Models\Sector;
use App\Models\TicketCategory;
use Illuminate\Http\RedirectResponse;

class TicketCategoryController extends Controller
{
    public function store(StoreCategoryRequest $request, Sector $sector): RedirectResponse
    {
        $sector->ticketCategories()->create($request->validated() + ['is_active' => true]);

        return back()->with('status', 'Categoria de chamado criada.');
    }

    public function update(StoreCategoryRequest $request, Sector $sector, TicketCategory $ticketCategory): RedirectResponse
    {
        $ticketCategory->update($request->validated());

        return back()->with('status', 'Categoria de chamado atualizada.');
    }

    public function destroy(Sector $sector, TicketCategory $ticketCategory): RedirectResponse
    {
        $this->authorize('manageSettings', $sector);
        $ticketCategory->delete();

        return back()->with('status', 'Categoria de chamado removida.');
    }
}
