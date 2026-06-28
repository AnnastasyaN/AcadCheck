<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Validation\Rules\Password;

#[Group('Authentication')]
class AuthController extends Controller
{
    use ApiResponse;

    /**
     * @summary Register
     * @description Mendaftarkan akun pengguna baru dan mengembalikan token akses. Pengguna akan langsung aktif setelah registrasi tanpa perlu verifikasi email.
     *
     * @unauthenticated
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8), 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => User::ROLE_USER,
            'is_active' => true,
        ]);

        return $this->created([
            'user' => $user,
            'token' => $user->createToken('api-token')->plainTextToken,
        ], 'Register berhasil.');
    }

    /**
     * @summary Login
     * @description Mengautentikasi pengguna menggunakan email dan password. Mengembalikan token Bearer yang harus disertakan pada header Authorization untuk mengakses endpoint terproteksi. Akun yang tidak aktif (is_active = false) tidak diizinkan login.
     *
     * @unauthenticated
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return $this->unauthorized('Email atau password salah.');
        }

        if (! $user->is_active) {
            return $this->forbidden('Akun tidak aktif.');
        }

        return $this->success([
            'user' => $user,
            'token' => $user->createToken('api-token')->plainTextToken,
        ], 'Login berhasil.');
    }

    /**
     * @summary Logout
     * @description Menghapus token akses Bearer yang digunakan pada request saat ini. Token yang telah dihapus tidak dapat digunakan kembali untuk mengakses endpoint terproteksi.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->success(null, 'Logout berhasil.');
    }

    /**
     * @summary Me
     * @description Mengembalikan data profil pengguna yang sedang terautentikasi berdasarkan token Bearer yang digunakan.
     */
    public function me(Request $request): JsonResponse
    {
        return $this->success($request->user());
    }
}
