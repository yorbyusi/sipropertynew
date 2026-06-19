<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class VerificationController extends Controller
{
    /**
     * Mark the authenticated user's email address as verified.
     * Dipanggil saat user klik link verifikasi di email.
     * Setelah verifikasi, redirect langsung ke halaman login frontend.
     */
    public function verify(Request $request, $id, $hash)
    {
        $frontendUrl = env('FRONTEND_URL', 'http://localhost:8100');

        $user = User::find($id);

        if (!$user) {
            Log::warning("Email verification failed: user ID {$id} not found.");
            return redirect($frontendUrl . '/login?verified=false&reason=user_not_found');
        }

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            Log::warning("Email verification failed: invalid hash for user ID {$id}.");
            return redirect($frontendUrl . '/login?verified=false&reason=invalid_link');
        }

        if ($user->hasVerifiedEmail()) {
            // Sudah terverifikasi sebelumnya — langsung redirect ke login
            return redirect($frontendUrl . '/login?verified=already');
        }

        if ($user->markEmailAsVerified()) {
            event(new \Illuminate\Auth\Events\Verified($user));
            Log::info("Email verified successfully for user ID {$id} ({$user->email}).");
        }

        // Redirect ke halaman login frontend dengan query param verified=true
        return redirect($frontendUrl . '/login?verified=true');
    }

    /**
     * Resend the email verification notification.
     */
    public function resend(Request $request)
    {
        if ($request->user()->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email sudah terverifikasi.'], 400);
        }

        $request->user()->sendEmailVerificationNotification();

        return response()->json(['message' => 'Link verifikasi telah dikirim ulang ke email Anda.']);
    }
}
