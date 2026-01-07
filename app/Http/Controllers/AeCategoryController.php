<?php

namespace App\Http\Controllers;

use App\Models\AeCategory;
use App\Http\Requests\AeCategoryRequest;

class AeCategoryController extends Controller
{
    public function index()
    {
        $categories = AeCategory::withCount('events')->paginate(10);
        return view('Ae-admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('Ae-admin.categories.create');
    }

    public function store(AeCategoryRequest $request)
    {
        AeCategory::create($request->validated());

        return redirect()->route('Ae.admin.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit(AeCategory $category)
    {
        return view('Ae-admin.categories.edit', compact('category'));
    }

    public function update(AeCategoryRequest $request, AeCategory $category)
    {
        $category->update($request->validated());

        return redirect()->route('Ae.admin.categories.index')
            ->with('success', 'Catégorie modifiée avec succès.');
    }

    public function destroy(AeCategory $category)
    {
        if ($category->events()->count() > 0) {
            return redirect()->route('Ae.admin.categories.index')
                ->with('error', 'Impossible de supprimer cette catégorie car elle contient des événements.');
        }

        $category->delete();

        return redirect()->route('Ae.admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}