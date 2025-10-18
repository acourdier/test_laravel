<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $google2fa = new Google2FA();

        if (!$user->google2fa_secret) {
            $secret = $google2fa->generateSecretKey();
            $user->google2fa_secret = $secret;
            $user->save();
        }

        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $user->google2fa_secret
        );

        return view('two-factor.setup', [
            'qrCodeUrl' => $qrCodeUrl,
            'secret' => $user->google2fa_secret,
            'enabled' => $user->two_factor_enabled
        ]);
    }

    public function enable(Request $request)
    {
        $request->validate([
            'code' => 'required|numeric'
        ]);

        $user = Auth::user();
        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey($user->google2fa_secret, $request->code);

        if ($valid) {
            $user->two_factor_enabled = true;

            // Generate recovery codes
            $recoveryCodes = [];
            for ($i = 0; $i < 8; $i++) {
                $recoveryCodes[] = Str::random(10);
            }
            $user->recovery_codes = encrypt(json_encode($recoveryCodes));
            $user->save();

            return redirect()->route('two-factor.setup')
                ->with('recovery_codes', $recoveryCodes)
                ->with('success', 'Two-factor authentication enabled successfully!');
        }

        return back()->withErrors(['code' => 'Invalid verification code']);
    }

    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        $user = Auth::user();

        if (!password_verify($request->password, $user->password)) {
            return back()->withErrors(['password' => 'Invalid password']);
        }

        $user->two_factor_enabled = false;
        $user->google2fa_secret = null;
        $user->recovery_codes = null;
        $user->save();

        return redirect()->route('two-factor.setup')
            ->with('success', 'Two-factor authentication disabled successfully!');
    }

    public function verify()
    {
        return view('two-factor.verify');
    }

    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required'
        ]);

        $user = Auth::user();
        $google2fa = new Google2FA();

        // Check if it's a recovery code
        if (strlen($request->code) === 10) {
            $recoveryCodes = json_decode(decrypt($user->recovery_codes), true);
            if (in_array($request->code, $recoveryCodes)) {
                // Remove used recovery code
                $recoveryCodes = array_diff($recoveryCodes, [$request->code]);
                $user->recovery_codes = encrypt(json_encode(array_values($recoveryCodes)));
                $user->save();

                session(['2fa_verified' => true]);
                return redirect()->intended('dashboard');
            }
        }

        // Verify TOTP code
        $valid = $google2fa->verifyKey($user->google2fa_secret, $request->code);

        if ($valid) {
            session(['2fa_verified' => true]);
            return redirect()->intended('dashboard');
        }

        return back()->withErrors(['code' => 'Invalid verification code']);
    }
}
