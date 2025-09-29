<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        return Theme::with('phase')->get(); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'phase_id' => 'required|exists:phases,id'
        ]);

        return Theme::create($request->all());
    }

    public function show($id)
    {
        return Theme::with('phase')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $theme = Theme::findOrFail($id);
        $theme->update($request->all());
        return $theme;
    }

    public function destroy($id)
    {
        Theme::destroy($id);
        return response()->json(['message' => 'Thème supprimé']);
    }
}
