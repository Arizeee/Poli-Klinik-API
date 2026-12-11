<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Username dan password wajib diisi.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $credentials = $validator->validated();
        $pegawai = Pegawai::where('email', $credentials['username'])
            ->orWhere('nip', $credentials['username'])
            ->first();

        if (! $pegawai || ! Hash::check($credentials['password'], $pegawai->password)) {
            return response()->json([
                'message' => 'Username atau password tidak valid.',
            ], 401);
        }

        $token = $pegawai->createToken('flutter-klinik')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => [
                'id' => $pegawai->id,
                'nama' => $pegawai->nama,
                'username' => $pegawai->email,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }
}
