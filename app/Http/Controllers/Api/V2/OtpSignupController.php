<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class OtpSignupController extends Controller
{
    private const TTL_MINUTES = 10;
    private const COOLDOWN_SECONDS = 60;
    private const MAX_ATTEMPTS = 5;

    private function key(string $email): string
    {
        return 'api_signup_otp_' . md5(strtolower(trim($email)));
    }

    // Step 1: validate data, store it as pending, email the code. No user is created.
    public function requestCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $email = strtolower(trim($request->email));
        $key = $this->key($email);

        $existing = Cache::get($key);
        if ($existing && (now()->timestamp - $existing['sent_at']) < self::COOLDOWN_SECONDS) {
            return response()->json([
                'result' => false,
                'message' => translate('Please wait before requesting another code.'),
                'seconds_remaining' => self::COOLDOWN_SECONDS - (now()->timestamp - $existing['sent_at']),
            ], 429);
        }

        $code = (string) random_int(100000, 999999);

        Cache::put($key, [
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make($request->password),
            'code' => $code,
            'attempts' => 0,
            'sent_at' => now()->timestamp,
        ], now()->addMinutes(self::TTL_MINUTES));

        if (!$this->sendCode($email, $request->name, $code)) {
            Cache::forget($key);
            return response()->json([
                'result' => false,
                'message' => translate('We could not send the verification email. Please try again later.'),
            ], 500);
        }

        return response()->json([
            'result' => true,
            'message' => translate('A verification code has been sent to your email'),
        ]);
    }

    // Step 2: check the code, then create the user and log them in.
    public function verifyCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $key = $this->key($request->email);
        $pending = Cache::get($key);

        if (!$pending) {
            return response()->json([
                'result' => false,
                'message' => translate('Your verification session has expired. Please request a new code.'),
            ], 410);
        }

        if ($pending['attempts'] >= self::MAX_ATTEMPTS) {
            Cache::forget($key);
            return response()->json([
                'result' => false,
                'message' => translate('Too many incorrect attempts. Please request a new code.'),
            ], 422);
        }

        if (!hash_equals($pending['code'], trim((string) $request->code))) {
            $pending['attempts']++;
            Cache::put($key, $pending, now()->addMinutes(self::TTL_MINUTES));
            return response()->json([
                'result' => false,
                'message' => translate('Incorrect code. Attempts remaining: ')
                    . max(0, self::MAX_ATTEMPTS - $pending['attempts']),
            ], 422);
        }

        // Someone may have registered this email while the code was pending.
        if (User::where('email', $pending['email'])->exists()) {
            Cache::forget($key);
            return response()->json([
                'result' => false,
                'message' => translate('The email has already been taken'),
            ], 422);
        }

        $user = new User();
        $user->name = $pending['name'];
        $user->email = $pending['email'];
        $user->password = $pending['password']; // already hashed
        $user->user_type = 'customer';
        $user->email_verified_at = now();
        $user->save();

        Cache::forget($key);

        // Same JSON as login: result, access_token, user
        return (new AuthController())->loginSuccess($user);
    }

    public function resendCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'result' => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $key = $this->key($request->email);
        $pending = Cache::get($key);

        if (!$pending) {
            return response()->json([
                'result' => false,
                'message' => translate('Your verification session has expired. Please request a new code.'),
            ], 410);
        }

        $wait = self::COOLDOWN_SECONDS - (now()->timestamp - $pending['sent_at']);
        if ($wait > 0) {
            return response()->json([
                'result' => false,
                'message' => translate('Please wait before requesting another code.'),
                'seconds_remaining' => $wait,
            ], 429);
        }

        $pending['code'] = (string) random_int(100000, 999999);
        $pending['attempts'] = 0;
        $pending['sent_at'] = now()->timestamp;
        Cache::put($key, $pending, now()->addMinutes(self::TTL_MINUTES));

        if (!$this->sendCode($pending['email'], $pending['name'], $pending['code'])) {
            return response()->json([
                'result' => false,
                'message' => translate('Failed to send verification code. Please try again later.'),
            ], 500);
        }

        return response()->json([
            'result' => true,
            'message' => translate('A new verification code has been sent to your email'),
        ]);
    }

    private function sendCode(string $email, string $name, string $code): bool
    {
        try {
            Mail::send('emails.otp_signup', [
                'name' => $name,
                'code' => $code,
            ], function ($message) use ($email) {
                $message->to($email)->subject('EcoMall - Your registration OTP');
            });
            return true;
        } catch (\Throwable $e) {
            Log::error('Signup OTP mail failed: ' . $e->getMessage());
            return false;
        }
    }
}