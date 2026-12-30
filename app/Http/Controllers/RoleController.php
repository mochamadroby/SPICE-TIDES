<?php

namespace App\Http\Controllers;

use App\Models\RoleCard;

class RoleController extends Controller
{
    public function __invoke(string $slug)
    {
        $roles = RoleCard::orderBy('sort')->orderBy('id')->get();
        $index = $roles->search(fn (RoleCard $r) => str($r->name)->slug()->value() === $slug);
        abort_if($index === false, 404);
        $count = $roles->count();

        return view('role', [
            'role' => $roles[$index],
            'number' => $index + 1,
            'count' => $count,
            'previous' => $roles[($index - 1 + $count) % $count],
            'next' => $roles[($index + 1) % $count],
            'others' => $roles->except($roles[$index]->id),
        ]);
    }
}
