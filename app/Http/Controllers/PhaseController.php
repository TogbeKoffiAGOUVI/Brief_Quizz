<?php

namespace App\Http\Controllers;

use App\Models\Phase;
use Illuminate\Http\Request;

class PhaseController extends Controller
{
    public function index()
    {
        return Phase::all(); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'points' => 'required|integer'
        ]);

        return Phase::create($request->all());
    }

    public function show($id)
    {
        return Phase::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $phase = Phase::findOrFail($id);
        $phase->update($request->all());
        return $phase;
    }

    public function destroy($id)
    {
        Phase::destroy($id);
        return response()->json(['message' => 'Phase supprimée']);
    }
}

