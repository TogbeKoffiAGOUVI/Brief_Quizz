<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            return response()->json([
                'status' => 'existing',
                'user' => $user
            ]);
        }

        return response()->json(['status' => 'new']);
    }

   
    public function register(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string'
        ]);

        $user = User::create([
            'email' => $request->email,
            'name' => $request->name
        ]);

        return response()->json([
            'status' => 'registered',
            'user' => $user
        ]);
    }

    
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email']));

        return response()->json(['message' => 'Profil mis à jour', 'user' => $user]);
    }
}
