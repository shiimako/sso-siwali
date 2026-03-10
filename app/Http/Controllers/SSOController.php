<?php

namespace App\Http\Controllers;

use App\Models\User;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SSOController extends Controller
{
    public function handleSSOCallback(Request $request)
    {
        $token = $request->input('token');

        if (!$token) {
            return redirect('/login')->with('error', 'Token not found, Please Log-in first.');
        }

        try {

            $pubKey = file_get_contents(config('services.jwt.public_key'));
            $decoded = JWT::decode($token, new Key($pubKey, config('services.jwt.algo')));

            if (($decoded->iss ?? null) !== config('services.jwt.issuer')) {
                return redirect('/login')->with('error', 'Issuer tidak valid.');
            }

            if (!in_array(config('services.jwt.audience'), $decoded->aud ?? [])) {
                return redirect('/login')->with('error', 'Audience tidak valid.');
            }

            $email = $decoded->email;
            $avatar = $decoded->avatar;

            $user = User::where('email', $email)
                ->first();

            if (!$user) {
                return redirect('/login')->with('error', 'Akses Ditolak: Data Anda belum terdaftar di sistem ini (Belum sinkron dengan Data Center).');
            }

            $user->update([
                'avatar' => $avatar,
            ]);

            Auth::login($user);

            return redirect('/');
        } catch (ExpiredException) {
            return redirect(config('services.sso.redirect'));
        } catch (\Exception $e) {
            Log::error('[PortalLogin] JWT Error: ' . $e->getMessage());
            return redirect('/login')->with('error', $e->getMessage());
        }
    }

}
