<?php

namespace App\Http\Controllers;

use App\Models\RoleCard;
use App\Models\ShipCard;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        [$specials, $gear] = ShipCard::orderBy('code')->get()->partition(fn ($c) => $c->category->value === 'special');

        return view('home', ['roles' => RoleCard::orderBy('sort')->orderBy('id')->get(), 'gear' => $gear, 'specials' => $specials]);
    }
}
