<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TwoFactorService $twoFactor) {}

    public function show(Request $request): View|RedirectResponse
    {
        if ($this->pendingUser($request) === null) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:64']]);

        $user = $this->pendingUser($request);

        if (! $user) {
            return redirect()->route('login');
        }

        $key = $this->attemptKey($user);
        $maxAttempts = (int) config('auth.two_factor_max_attempts');

        // Too many wrong codes cancels this pending sign-in. The password must be typed again.
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $this->cancelPending($request, $key);

            throw ValidationException::withMessages([
                'code' => 'Too many wrong codes. Sign in again to get a new challenge.',
            ]);
        }

        if (! $this->twoFactor->challenge($user, $request->string('code'))) {
            RateLimiter::hit($key, 600);

            throw ValidationException::withMessages([
                'code' => 'That code is not valid.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->forget(['two_factor_user_id', 'two_factor_expires_at']);

        Auth::login($user, (bool) $request->session()->pull('two_factor_remember', false));

        $request->session()->regenerate();
        $user->registerSuccessfulLogin();

        return redirect()->intended(route('dashboard'));
    }

    /** The user whose password was verified, if the challenge is still open and in time. */
    private function pendingUser(Request $request): ?User
    {
        $userId = $request->session()->get('two_factor_user_id');
        $expiresAt = (int) $request->session()->get('two_factor_expires_at', 0);

        if (! $userId) {
            return null;
        }

        if ($expiresAt < now()->timestamp) {
            $request->session()->forget(['two_factor_user_id', 'two_factor_remember', 'two_factor_expires_at']);

            return null;
        }

        return User::find($userId);
    }

    private function cancelPending(Request $request, string $key): void
    {
        RateLimiter::clear($key);
        $request->session()->forget(['two_factor_user_id', 'two_factor_remember', 'two_factor_expires_at']);
    }

    private function attemptKey(User $user): string
    {
        return 'two-factor:'.$user->id;
    }
}
