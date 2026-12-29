<?php

namespace App\Http\Controllers;

use App\Models\PreOrder;
use Illuminate\Http\Request;

class PreOrderController extends Controller
{
    public function store(Request $request)
    {
        PreOrder::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'quantity' => ['required', 'integer', 'between:1,10'],
            'note' => ['nullable', 'string', 'max:500'],
        ]));

        return back()->with('ok', 'Terima kasih, pre-order kamu sudah tercatat.');
    }

    public function index()
    {
        return view('admin.preorders', ['orders' => PreOrder::latest()->paginate(20)]);
    }

    public function destroy(PreOrder $preOrder)
    {
        $preOrder->delete();

        return back()->with('ok', 'Pre-order dihapus.');
    }
}
