<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Lihat profil dan level akun
    public function show(Request $request)
    {
        return response()->json($request->user()->only('name', 'email', 'phone', 'role', 'level', 'status'));
    }

    // Ubah nama dan nomor HP
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => ['required', 'string', 'max:20', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->forceFill($data)->save();
        AuditLog::record($user->id, 'ubah_profil');

        return back();
    }
}