<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    private function generateMathChallenge(): array
    {
        $num1 = rand(1, 9);
        $num2 = rand(1, 9);
        $operation = rand(0, 1) ? '+' : '*';

        $solution = $operation === '+' ? ($num1 + $num2) : ($num1 * $num2);

        session(['math_captcha_solution' => $solution]);

        return [
            'question' => "What is {$num1} {$operation} {$num2}?",
        ];
    }

    private function validateCaptcha(Request $request): void
    {
        $request->validate([
            'captcha_answer' => ['required', 'numeric', function ($attribute, $value, $fail) {
                if (session('math_captcha_solution') === null || (int) $value !== (int) session('math_captcha_solution')) {
                    $fail('The security math challenge answer is incorrect. Please try again.');
                }
            }],
        ]);

        session()->forget('math_captcha_solution');
    }

    public function showRegister()
    {
        $challenge = $this->generateMathChallenge();

        return view('auth.register', compact('challenge'));
    }

    public function register(Request $request)
    {
        $this->validateCaptcha($request);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:2,3'],
            'bar_number' => ['required_if:role,2', 'nullable', 'string', 'unique:lawyer_profiles,bar_number'],
            'specialty' => ['required_if:role,2', 'nullable', 'string'],
            'phone' => ['required_if:role,3', 'nullable', 'string'],
            'company_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => (int) $validated['role'],
        ]);

        if ($user->isLawyer()) {
            $user->lawyerProfile()->create([
                'bar_number' => $validated['bar_number'],
                'specialty' => $validated['specialty'],
                'is_active' => true,
            ]);
        } elseif ($user->isClient()) {
            $user->clientProfile()->create([
                'phone' => $validated['phone'],
                'company_name' => $validated['company_name'] ?? null,
            ]);
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function showLogin()
    {
        $challenge = $this->generateMathChallenge();

        return view('auth.login', compact('challenge'));
    }

    public function login(Request $request)
    {
        $this->validateCaptcha($request);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showForgotPassword()
    {
        $challenge = $this->generateMathChallenge();

        return view('auth.forgot-password', compact('challenge'));
    }

    public function sendResetLink(Request $request)
    {
        $this->validateCaptcha($request);

        $request->validate(['email' => 'required|email|exists:users,email']);

        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetPassword(Request $request, string $token)
    {
        $challenge = $this->generateMathChallenge();

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
            'challenge' => $challenge,
        ]);
    }

    public function resetPassword(Request $request)
    {
        $this->validateCaptcha($request);

        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
