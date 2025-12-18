<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    protected $maxAttempts = 5;
    protected $decayMinutes = 15;

    public function login(Request $request)
    {
        // Verificar si hay demasiados intentos
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'min:8'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.max' => 'El correo electrónico no debe exceder 255 caracteres.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            return $this->handleSuccessfulLogin($request);
        }

        $this->handleFailedLogin($request);
        return $this->sendFailedLoginResponse($request);
    }

    protected function hasTooManyLoginAttempts(Request $request): bool
    {
        return RateLimiter::tooManyAttempts(
            $this->throttleKey($request), 
            $this->maxAttempts
        );
    }

    protected function throttleKey(Request $request): string
    {
        return Str::transliterate(Str::lower($request->input('email')).'|'.$request->ip());
    }

    protected function incrementLoginAttempts(Request $request): void
    {
        RateLimiter::hit(
            $this->throttleKey($request), 
            $this->decayMinutes * 60
        );
    }

    protected function retriesLeft(Request $request): int
    {
        return RateLimiter::retriesLeft(
            $this->throttleKey($request), 
            $this->maxAttempts
        );
    }

    protected function handleSuccessfulLogin(Request $request)
    {
        $user = Auth::user();
        
        // Limpiar intentos fallidos
        RateLimiter::clear($this->throttleKey($request));
        
        // Actualizar información de último login
        $user->update([
            'last_login_at' => Carbon::now(),
            'last_login_ip' => $request->ip(),
        ]);

        $request->session()->regenerate();

        \Log::info('User logged in', [
            'user_id' => $user->id,
            'email' => $user->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return $this->getRedirectRoute($user);
    }

    protected function handleFailedLogin(Request $request): void
    {
        $this->incrementLoginAttempts($request);
        
        \Log::warning('Failed login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'attempts_left' => $this->retriesLeft($request),
        ]);
    }

    protected function getRedirectRoute(User $user)
    {
        return match((int) $user->codTipoUsuarioF) {
            1 => redirect()->intended(route('cliente'))->with('success', '¡Bienvenido de nuevo!'),
            2 => redirect()->intended(route('entrenador'))->with('success', '¡Bienvenida de nuevo!'),
            3 => redirect()->intended(route('encargado'))->with('success', '¡Bienvenida de nuevo!'),
            5 => redirect()->intended(route('propietario'))->with('success', '¡Bienvenida de nuevo!'),
            default => redirect()->intended(route('sesion'))->with('success', '¡Bienvenido!'),
        };
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $attemptsLeft = $this->retriesLeft($request);
        
        $errors = [
            'email' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ];

        if ($attemptsLeft <= 3) {
            $errors['email'] .= " Te quedan {$attemptsLeft} intentos.";
        }

        throw ValidationException::withMessages($errors);
    }

    protected function sendLockoutResponse(Request $request)
    {
        $seconds = RateLimiter::availableIn($this->throttleKey($request));
        $minutes = ceil($seconds / 60);

        throw ValidationException::withMessages([
            'email' => [
                sprintf(
                    'Demasiados intentos de inicio de sesión. Su cuenta ha sido bloqueada temporalmente. Por favor, intente nuevamente en %d minutos.',
                    $minutes
                )
            ],
        ]);
    }

    protected function fireLockoutEvent(Request $request): void
    {
        \Log::warning('Account lockout triggered', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'attempts' => $this->maxAttempts,
            'blocked_until' => now()->addMinutes($this->decayMinutes),
        ]);
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        // Get user info before logout for logging
        $user = Auth::user();
        $userId = $user ? $user->id : null;
        $userEmail = $user ? $user->email : null;

        // Perform logout
        Auth::logout();

        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Clear all sessions
        Session::flush();

        // Log logout
        if ($userId) {
            \Log::info('User logged out', [
                'user_id' => $userId,
                'email' => $userEmail,
                'ip' => $request->ip(),
            ]);
        }

        // Redirect with cache prevention headers
        return redirect()
            ->route('login')
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, must-revalidate, max-age=0',
                'Pragma' => 'no-cache',
                'Expires' => 'Fri, 01 Jan 1990 00:00:00 GMT',
            ])
            ->with('success', 'Has cerrado sesión correctamente.');
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->getRedirectRoute(Auth::user());
        }

        return view('auth.login');
    }
    public function create(Request $request)
    {
        return Inertia::render('Auth/ForgotPassword', [
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Maneja la solicitud de enlace de restablecimiento de contraseña.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'El campo email es obligatorio.',
            'email.email' => 'Debe ingresar un email válido.',
            'email.exists' => 'No encontramos un usuario con ese email.',
        ]);

        // Personalizar el mensaje de éxito
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', __($status));
        }

        return back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }
    public function createReset(Request $request)
    {
        return Inertia::render('Auth/ResetPassword', [
            'email' => $request->email,
            'token' => $request->route('token'),
            'status' => $request->session()->get('status'),
        ]);
    }
    public function storeReset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'password.required' => 'La contraseña es obligatoria.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) use ($request) {
                $user->forceFill([
                    'password' => Hash::make($request->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status == Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', __($status));
        }

        return back()->withInput($request->only('email'))
                    ->withErrors(['email' => __($status)]);
    }
}