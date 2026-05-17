<?php

namespace App\Http\Controllers;

use App\Models\Activite;
use App\Models\Club;
use App\Models\Eleve;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class EleveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $eleves = Eleve::all();
        return view('eleves.index', compact('eleves'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clubs = Club::all();
        return view('eleves.create', compact('clubs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Eleve::create([
            'nom'=>$request->nom,
            'prenom'=>$request->prenom,
            'club_id'=>$request->club_id
        ]);
        return redirect()->route('eleves.index')->with('success', 'ajout avec succes');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $activites = Activite::all();
        $eleve = Eleve::findOrFail($id);
        return view('eleves.show', compact('eleve','activites'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $clubs = Club::all();
        $eleve = Eleve::findOrFail($id);
        return view('eleves.edit', compact('eleve','clubs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Eleve $eleve)
    {
        $eleve->update([
            'nom'=>$request->nom,
            'prenom'=>$request->prenom,
            'club_id'=>$request->club_id
        ]);
        return redirect()->route('eleves.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        
        $eleve = Eleve::findOrFail($id);
        $eleve->activites()->detach();
        $eleve->delete();
        return redirect()->back();
    }
}
