<?php

namespace App\Http\Controllers;

use App\Enums\SpiceType;
use App\Models\Island;
use App\Models\RoleCard;
use App\Models\ShipCard;
use App\Models\SpiceCard;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $spices = SpiceCard::where('type', '!=', SpiceType::Mutiara)->orderBy('id')->get()
            ->unique(fn (SpiceCard $card) => $card->type->value)
            ->map(fn (SpiceCard $card) => ['name' => $card->name, 'fact' => $card->fun_fact, 'points' => $card->points])
            ->values();

        return view('home', [
            'islandCount' => Island::where('is_active', true)->count(),
            'spices' => $spices,
            'ships' => ShipCard::orderBy('code')->take(4)->get(),
            'roles' => RoleCard::orderBy('id')->take(4)->get(),
        ]);
    }
}
