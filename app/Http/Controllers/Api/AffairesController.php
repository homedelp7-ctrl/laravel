<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Affaires;

class AffairesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      return response()->json(Affaires::all(),200);

        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'affaire' => 'required|string',
            'evidences' => 'required|integer',
            'ADN' => 'required|string',
            'PJ' => 'required|string',
            'date' => 'required|integer',
            'Arrondissement' => 'required|string',
        ]);

        $Affaires = Affaires::create($request->all());
        return response()->json($Affaires, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      return response()->json(Affaires::findOrFail($id),200);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'affaire' => 'required|string',
            'evidences' => 'required|integer',
            'ADN' => 'required|string',
            'PJ' => 'required|string',
            'date' => 'required|integer',
            'Arrondissement' => 'required|string',
        ]);
      $Affaires = Affaires::findOrFail($id);
      $Affaires->update($request->all());
      return response()->json($Affaires,200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
     return response()->json(Affaires::destroy($id),204);


    }
}
