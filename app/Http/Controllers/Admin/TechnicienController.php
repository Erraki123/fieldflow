<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Technicien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TechnicienController extends Controller
{
    public function index()
    {
        $techniciens = Technicien::with(['user.categories'])->get();
        $allCategories = Category::where('actif', true)->get();
        return view('admin.techniciens.index', compact('techniciens', 'allCategories'));
    }

    public function create()
    {
        $categories = Category::where('actif', true)->get();
        return view('admin.techniciens.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'cin' => 'required|string|unique:techniciens',
            'email' => 'required|email|unique:users',
            'telephone' => 'required|string',
            'adresse' => 'nullable|string',
            'ville' => 'nullable|string',
            'pays' => 'nullable|string',
            'date_naissance' => 'nullable|date',
            'date_embauche' => 'nullable|date',
            'notes' => 'nullable|string',
            'categories' => 'required|array',
            'password' => 'required|min:8',
        ]);

        $user = User::create([
            'name' => $request->prenom . ' ' . $request->nom,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'technicien',
            'phone' => $request->telephone,
        ]);

        $user->categories()->attach($request->categories);

        Technicien::create([
            'user_id' => $user->id,
            'cin' => $request->cin,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'pays' => $request->pays ?? 'Maroc',
            'date_naissance' => $request->date_naissance,
            'date_embauche' => $request->date_embauche,
            'notes' => $request->notes,
        ]);

        return redirect()->route('admin.techniciens.index')
            ->with('success', 'Technicien créé avec succès');
    }

    public function edit(Technicien $technicien)
    {
        $categories = Category::where('actif', true)->get();
        $selectedCats = $technicien->user->categories->pluck('id')->toArray();

        return view('admin.techniciens.edit', compact('technicien', 'categories', 'selectedCats'));
    }

    public function update(Request $request, Technicien $technicien)
    {
        $request->validate([
            'nom' => 'required|string',
            'prenom' => 'required|string',
            'telephone' => 'required|string',
            'categories' => 'required|array',
        ]);

        $technicien->update($request->except(['categories', 'password', 'email']));
        $technicien->user->categories()->sync($request->categories);

        if ($request->password) {
            $technicien->user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->route('admin.techniciens.index')
            ->with('success', 'Technicien mis à jour');
    }
}
