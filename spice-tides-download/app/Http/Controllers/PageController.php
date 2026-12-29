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
        return view('ar', ['roles' => RoleCard::orderBy('target_index')->get()]);
    }

    public function download()
    {
        // A link from .env wins; otherwise use an APK placed on the public disk.
        $url = config('spice.download_url');
        $file = 'app/spice-tides.apk';

        if (! $url && Storage::disk('public')->exists($file)) {
            $url = asset('storage/'.$file);
        }

        return view('download', ['url' => $url]);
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
