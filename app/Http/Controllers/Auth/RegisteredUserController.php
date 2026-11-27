<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Roles a visitor may choose at registration. Admin is never listed here.
     */
    protected const PUBLIC_ROLES = [
        User::ROLE_NGO,
        User::ROLE_ORGANIZATION,
    ];

    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register', ['roles' => self::PUBLIC_ROLES]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['nullable', 'string', Rule::in(self::PUBLIC_ROLES)],
        ]);

        $user = new User([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Not mass-assignable on purpose; set explicitly from the validated value.
        $user->role = $request->role ?? User::ROLE_NGO;
        $user->save();

        event(new Registered($user));

        Auth::login($user);

        return redirect($this->homeFor($user));
    }

    /**
     * Same landing pages as the login controller.
     */
    protected function homeFor(User $user): string
    {
        return route('dashboard', absolute: false);
    }
}
