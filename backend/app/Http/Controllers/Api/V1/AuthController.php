<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Resources\Api\V1\PelangganResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Socialite;

class AuthController extends Controller
{
    public function register(RegisterRequest $request): JsonResponse
    {
        $dataValid = $request->validated();

        $dataUser = Arr::only($dataValid, ['name', 'email', 'password']);

        $dataPelanggan = Arr::only($dataValid, ['alamat', 'telepon']);

        $user = User::create($dataUser);

        if (isset($dataValid['foto_url'])) {
            $fotoPath = $request->file('foto_url')->store('foto_pelanggan', 'public');
            $dataPelanggan['foto_url'] = $fotoPath;
        }

        $user->pelanggan()->create($dataPelanggan);

        $authToken = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'auth_token' => $authToken,
                'user' => new PelangganResource($user),
            ],
        ], 201);
    }

    public function login(LoginRequest $request): JsonResponse
    {
        $kredensial = $request->validated();

        if (!Auth::attempt($kredensial)) {
            throw ValidationException::withMessages(['email' => 'Email atau password salah']);
        }

        $user = $request->user();

        $authToken = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Login berhasil',
            'data' => [
                'auth_token' => $authToken,
                'user' => new PelangganResource($user),
            ],
        ]);
    }

    public function loginGoogle(Request $request): JsonResponse
    {
        try {
            logger($request->access_token);

            $googleUser = Socialite::driver('google')->userFromToken($request->access_token);
        } catch (\Exception $e) {
            logger($e);

            return response()->json(['message' => 'Invalid Google Access Token'], 401);
        }

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt(Str::random(16)), // Buat password acak
            ]
        );

        $user->markEmailAsVerified();

        // 3. Hasilkan Token Sanctum
        $token = $user->createToken('auth_token')->plainTextToken;

        // 4. Kirim Token Sanctum kembali ke Flutter
        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
            ],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logout berhasil',
        ]);
    }

    public function perbaruiProfil(Request $request)
    {
        $request->validate(['foto_url' => ['required', 'image', 'max:2048']]);

        $pelanggan = $request->user()->pelanggan;

        if ($pelanggan->foto_url && Storage::disk('public')->exists($pelanggan->foto_url)) {
            Storage::disk('public')->delete($pelanggan->foto_url);
        }

        $fotoPath = $request->file('foto_url')->store('foto_pelanggan', 'public');
        $pelanggan->update(['foto_url' => $fotoPath]);

        return response()->json([
            'success' => true,
            'message' => 'Foto profil berhasil diperbarui',
            'data' => [
                'foto_url' => Storage::url($fotoPath),
            ],
        ]);
    }
}
