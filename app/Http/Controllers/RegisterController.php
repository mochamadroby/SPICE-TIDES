<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function __invoke(RegisterRequest $request)
    {
        Auth::login(User::create($request->safe()->only(['name', 'email', 'password'])));
        $request->session()->regenerate();

        return redirect()->route('home');
    }
}
