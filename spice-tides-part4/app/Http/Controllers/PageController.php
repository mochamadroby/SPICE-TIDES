<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Models\Island;
use App\Models\RoleCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PageController extends Controller
{
    public function map()
    {
        return view('map', ['islands' => Island::with('spiceCards')->where('is_active', true)->orderBy('sequence')->get()]);
    }

    public function ar()
    {
        return view('ar', ['roles' => RoleCard::orderBy('target_index')->get(), 'hasMind' => Storage::disk('public')->exists('ar/roles.mind')]);
    }

    public function camera()
    {
        abort_unless(Storage::disk('public')->exists('ar/roles.mind'), 404);

        return view('camera', ['roles' => RoleCard::whereNotNull('model_path')->whereNotNull('target_index')->get()]);
    }

    public function login(LoginRequest $request)
    {
        if (! Auth::attempt($request->safe()->only(['email', 'password']))) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($request->user()->isAdmin() ? '/admin/role-cards' : '/');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
