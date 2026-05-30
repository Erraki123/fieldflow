<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('interventions')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'icone' => 'nullable|string',
            'couleur' => 'nullable|string',
        ]);

        Category::create([
            'nom' => $request->nom,
            'icone' => $request->icone,
            'couleur' => $request->couleur,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès');
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'icone' => 'nullable|string',
            'couleur' => 'nullable|string',
        ]);

        $category->update([
            'nom' => $request->nom,
            'icone' => $request->icone,
            'couleur' => $request->couleur,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée');
    }
}
