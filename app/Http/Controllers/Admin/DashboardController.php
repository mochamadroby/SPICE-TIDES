<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'stats' => [
                'Peran' => Models\RoleCard::count(),
                'Jenis kartu dek' => Models\ShipCard::count(),
                'Pulau' => Models\Island::count(),
                'Pesanan masuk' => Models\PreOrder::count(),
                'Pemain terdaftar' => Models\User::where('role', 'player')->count(),
            ],
            'orders' => Models\PreOrder::latest()->take(5)->get(),
            'scores' => Models\Score::with('user')->orderByDesc('points')->take(5)->get(),
        ]);
    }

    public function players()
    {
        return view('admin.players', [
            'players' => Models\User::where('role', 'player')->withCount('gameSessions')->latest()->paginate(10, ['*'], 'pemain'),
            'scores' => Models\Score::with('user')->latest()->paginate(10, ['*'], 'skor'),
        ]);
    }

    public function destroyScore(Models\Score $score)
    {
        $score->delete();

        return back()->with('ok', 'Skor dihapus.');
    }

    public function photo(Request $request)
    {
        $data = $request->validate([
            'slot' => ['required', 'integer', 'between:1,3'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg', 'max:4096'],
        ]);
        $request->file('photo')->move(public_path('img/playtest'), $data['slot'].'.jpg');

        return back()->with('ok', 'Foto playtest tersimpan.');
    }

    public function orderStatus(Request $request, Models\PreOrder $preOrder)
    {
        $preOrder->update($request->validate(['status' => ['required', 'in:baru,diproses,selesai']]));

        return back()->with('ok', 'Status diperbarui.');
    }
}
