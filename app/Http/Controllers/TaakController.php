<?php

namespace App\Http\Controllers;

use App\Models\Taak;
use App\Models\Categorie;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaakController extends Controller
{
    public function index()
    {
        $taken = Auth::user()->taken()
            ->actief()
            ->nietVerwijderd()
            ->with('categorie')
            ->orderBy('AangemaaktDatum', 'desc')
            ->get();

        return view('taken.index', compact('taken'));
    }

    public function create()
    {
        $categorieen = Auth::user()->categorieen()
            ->where('IsActief', true)
            ->get();

        return view('taken.create', compact('categorieen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Titel' => 'required|string|max:200',
            'Omschrijving' => 'nullable|string|max:250',
            'CategorieId' => 'nullable|exists:categorieen,Id',
            'Status' => 'in:todo,in_progress,done',
            'Prioriteit' => 'in:laag,normaal,hoog',
            'Startdatum' => 'nullable|date',
            'Einddatum' => 'nullable|date|after_or_equal:Startdatum'
        ]);

        Taak::create([
            'UserId' => Auth::id(),
            'CategorieId' => $request->CategorieId,
            'Titel' => $request->Titel,
            'Omschrijving' => $request->Omschrijving,
            'Status' => $request->Status ?? 'todo',
            'Prioriteit' => $request->Prioriteit ?? 'normaal',
            'Startdatum' => $request->Startdatum,
            'Einddatum' => $request->Einddatum,
        ]);

        return redirect()->route('taken.index')->with('success', 'Taak succesvol aangemaakt!');
    }

    public function show(Taak $taak)
    {
        // Check if user owns this task
        if ($taak->UserId !== Auth::id()) {
            abort(403);
        }

        $taak->load('categorie', 'subtaken');
        
        return view('taken.show', compact('taak'));
    }

    public function edit(Taak $taak)
    {
        // Check if user owns this task
        if ($taak->UserId !== Auth::id()) {
            abort(403);
        }

        $categorieen = Auth::user()->categorieen()
            ->where('IsActief', true)
            ->get();

        return view('taken.edit', compact('taak', 'categorieen'));
    }

    public function update(Request $request, Taak $taak)
    {
        // Check if user owns this task
        if ($taak->UserId !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'Titel' => 'required|string|max:200',
            'Omschrijving' => 'nullable|string|max:250',
            'CategorieId' => 'nullable|exists:categorieen,Id',
            'Status' => 'in:todo,in_progress,done',
            'Prioriteit' => 'in:laag,normaal,hoog',
            'Startdatum' => 'nullable|date',
            'Einddatum' => 'nullable|date|after_or_equal:Startdatum'
        ]);

        $taak->update($request->only([
            'CategorieId', 'Titel', 'Omschrijving', 'Status', 
            'Prioriteit', 'Startdatum', 'Einddatum'
        ]));

        return redirect()->route('taken.index')->with('success', 'Taak succesvol bijgewerkt!');
    }

    public function destroy(Taak $taak)
    {
        // Check if user owns this task
        if ($taak->UserId !== Auth::id()) {
            abort(403);
        }

        $taak->update([
            'Verwijderd_op' => now(),
            'IsActief' => false
        ]);

        return redirect()->route('taken.index')->with('success', 'Taak succesvol verwijderd!');
    }

    public function toggleStatus(Taak $taak)
    {
        // Check if user owns this task
        if ($taak->UserId !== Auth::id()) {
            abort(403);
        }

        $newStatus = match($taak->Status) {
            'todo' => 'in_progress',
            'in_progress' => 'done',
            'done' => 'todo',
            default => 'todo'
        };

        $taak->update(['Status' => $newStatus]);

        return back()->with('success', 'Status bijgewerkt!');
    }
}