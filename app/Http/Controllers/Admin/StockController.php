<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PieceStock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $pieces = PieceStock::orderBy('designation')->get();
        $alertes = PieceStock::enAlerte()->count();

        return view('admin.stock.index', compact('pieces', 'alertes'));
    }

    public function create()
    {
        return view('admin.stock.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'reference'      => 'required|string|unique:pieces_stock',
            'designation'    => 'required|string',
            'categorie'      => 'nullable|string',
            'quantite_stock' => 'required|integer|min:0',
            'seuil_alerte'   => 'required|integer|min:0',
            'prix_unitaire'  => 'required|numeric|min:0',
            'fournisseur'    => 'nullable|string',
            'description'    => 'nullable|string',
        ]);

        PieceStock::create($request->all());

        return redirect()->route('admin.stock.index')
                         ->with('success', 'Pièce ajoutée au stock');
    }

    public function edit(PieceStock $stock)
    {
        return view('admin.stock.edit', compact('stock'));
    }

    public function update(Request $request, PieceStock $stock)
    {
        $request->validate([
            'designation'    => 'required|string',
            'quantite_stock' => 'required|integer|min:0',
            'seuil_alerte'   => 'required|integer|min:0',
            'prix_unitaire'  => 'required|numeric|min:0',
        ]);

        $stock->update($request->all());

        return redirect()->route('admin.stock.index')
                         ->with('success', 'Pièce mise à jour');
    }

    public function destroy(PieceStock $stock)
    {
        $stock->delete();

        return redirect()->route('admin.stock.index')
                         ->with('success', 'Pièce supprimée');
    }

    public function ajuster(Request $request, PieceStock $stock)
    {
        $request->validate([
            'operation' => 'required|in:ajouter,retirer',
            'quantite'  => 'required|integer|min:1',
        ]);

        if ($request->operation === 'ajouter') {
            $stock->increment('quantite_stock', $request->quantite);
        } else {
            if ($stock->quantite_stock < $request->quantite) {
                return back()->with('error', 'Quantité insuffisante en stock');
            }
            $stock->decrement('quantite_stock', $request->quantite);
        }

        return back()->with('success', 'Stock mis à jour');
    }
}
