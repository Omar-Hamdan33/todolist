<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategorieController extends Controller
{
    public function index()
    {
        $categorieen = Auth::user()->categorieen()
            ->where('IsActief', true)
            ->orderBy('Naam')
            ->get();

        return view('categorieen.index', compact('categorieen'));
    }

    public function create()
    {
        return view('categorieen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Naam' => 'required|string|max:120',
            'kleur_hex' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
            'Opmerking' => 'nullable|string|max:255'
        ]);

        Categorie::create([
            'UserId' => Auth::id(),
            'Naam' => $request->Naam,
            'kleur_hex' => $request->kleur_hex,
            'Opmerking' => $request->Opmerking,
        ]);

        return redirect()->route('categorieen.index')->with('success', 'Categorie succesvol aangemaakt!');
    }

    public function edit(Categorie $categorie)
    {
        // Check if user owns this category
        if ($categorie->UserId !== Auth::id()) {
            abort(403);
        }

        return view('categorieen.edit', compact('categorie'));
    }

    public function update(Request $request, Categorie $categorie)
    {
        // Check if user owns this category
        if ($categorie->UserId !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'Naam' => 'required|string|max:120',
            'kleur_hex' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
            'Opmerking' => 'nullable|string|max:255'
        ]);

        $categorie->update($request->only(['Naam', 'kleur_hex', 'Opmerking']));

        return redirect()->route('categorieen.index')->with('success', 'Categorie succesvol bijgewerkt!');
    }

    public function destroy(Categorie $categorie)
    {
        // Check if user owns this category
        if ($categorie->UserId !== Auth::id()) {
            abort(403);
        }

        $categorie->update(['IsActief' => false]);

        return redirect()->route('categorieen.index')->with('success', 'Categorie succesvol verwijderd!');
    }
}