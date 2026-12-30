<?php

namespace App\Http\Controllers;

use App\Models\Island;
use App\Models\RoleCard;
use App\Models\ShipCard;

class CardController extends Controller
{
    public function __invoke()
    {
        return view('cards', [
            'ships' => ShipCard::orderBy('code')->get(),
            'roles' => RoleCard::orderBy('sort')->orderBy('id')->get(),
            'islands' => Island::with('spiceCards')->orderBy('sequence')->get(),
        ]);
    }
}
