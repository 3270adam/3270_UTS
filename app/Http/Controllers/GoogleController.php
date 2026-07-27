<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect ke halaman login Google
     */
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Callback setelah login Google berhasil
     */
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // Cari user berdasarkan email
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {

                // Jika belum ada, buat akun customer baru
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'password' => bcrypt(uniqid()),
                    'role' => 'customer',
                    'email_verified_at' => now(),
                ]);
            } else {

                // Update data Google
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'role' => $user->role === 'admin' ? 'admin' : 'customer',
                ]);
            }

            Auth::login($user, true);

            return redirect()->route('home')
                ->with('success', 'Berhasil login menggunakan Google.');
        } catch (Exception $e) {

            return redirect()->route('customer.login')
                ->with('error', 'Login Google gagal: ' . $e->getMessage());
        }
    }
}
