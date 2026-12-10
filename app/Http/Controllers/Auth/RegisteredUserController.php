<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge(['username' => Str::lower(trim((string) $request->input('username')))]);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => User::usernameRules(),
            'nim' => ['required', 'string', 'max:20', 'unique:users,nim'],
            'semester' => ['required', 'string', 'in:1,2,3,4,5,6,7,8'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], User::usernameMessages());

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'nim' => $request->nim,
            'semester' => $request->semester,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('beranda');
    }
}
