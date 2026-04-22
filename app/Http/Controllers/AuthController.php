<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email',
                'password' => 'required|string|min:6',
            ],
            [
                'name.required' => 'Nama wajib diisi.',
                'name.string' => 'Nama harus berupa teks.',
                'name.max' => 'Nama tidak boleh lebih dari 255 karakter.',

                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Email harus berupa format email yang valid.',
                'email.max' => 'Email tidak boleh lebih dari 255 karakter.',
                'email.unique' => 'Email sudah digunakan.',

                'password.required' => 'Password wajib diisi.',
                'password.string' => 'Password harus berupa teks.',
                'password.min' => 'Password minimal 6 karakter.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Registrasi gagal. Periksa kembali input Anda.',
                'errors' => $validator->errors(),
                'data' => null
            ], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);

        return response()->json([
            'status' => 'Success',
            'message' => 'User berhasil didaftarkan.',
            'data' => $user
        ], 201);
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (!$token = Auth::guard('api')->attempt($credentials)) {
            return response()->json([
                'status' => 'Failed',
                'message' => 'Email atau password salah.',
                'data' => null
            ], 401);
        }

        return response()->json([
            'status' => 'Success',
            'message' => 'Login berhasil.',
            'data' => [
                'token' => $token,
                'token_type' => 'bearer'
            ]
        ], 200);
    }

    public function me()
    {
        return response()->json([
            'status' => 'Success',
            'message' => 'Data user login berhasil diambil.',
            'data' => Auth::guard('api')->user()
        ], 200);
    }

    public function logout()
    {
        Auth::guard('api')->logout();

        return response()->json([
            'status' => 'Success',
            'message' => 'Logout berhasil.',
            'data' => null
        ], 200);
    }
}
