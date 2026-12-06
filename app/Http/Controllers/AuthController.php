<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use App\Rules\Turnstile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('login');
    }

    public function showRegister(): View
    {
        return view('register');
    }

    public function verify(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
            ...Turnstile::rules($request->ip()),
        ]);
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->with('error', 'Invalid credentials');
        }

        // Prevent session fixation.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index'));
    }

    public function registerCompany(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'company_name' => ['required', 'string', 'max:255'],
            'company_address' => ['required', 'string', 'max:255'],
            'company_ssm' => ['required', 'string', 'max:50'],
            ...Turnstile::rules($request->ip()),
        ]);

        try {
            $user = DB::transaction(function () use ($data) {
                $company = Company::create([
                    'name' => $data['company_name'],
                    'address' => $data['company_address'],
                    'ssm' => $data['company_ssm'],
                ]);

                $user = new User([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]);
                $user->forceFill([
                    'level' => User::LEVEL_ADMIN,
                    'company_id' => $company->id,
                ])->save();

                return $user;
            });
        } catch (\Throwable $th) {
            Log::error('Register company error: '.$th->getMessage());

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Something went wrong');
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
