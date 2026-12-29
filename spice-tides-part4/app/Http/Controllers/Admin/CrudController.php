<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ShipCardCategory;
use App\Enums\SpiceType;
use App\Http\Controllers\Controller;
use App\Http\Requests;
use App\Models;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CrudController extends Controller
{
    private const FILES = [
        'image' => ['image_path', 'images', ['image', 'max:4096']],
        'marker' => ['marker_image_path', 'markers', ['image', 'max:4096']],
        'model' => ['model_path', 'models', ['file', 'extensions:glb', 'max:20480']],
    ];

    // field => [input type, default]
    private function config(Request $request): array
    {
        $type = explode('.', $request->route()->getName())[1];
        $enum = fn (string $class) => collect($class::cases())->mapWithKeys(fn ($c) => [$c->value => $c->name])->all();

        return ['type' => $type] + match ($type) {
            'role-cards' => ['title' => 'Kartu Peran', 'model' => Models\RoleCard::class, 'request' => Requests\RoleCardRequest::class, 'param' => 'role_card',
                'fields' => ['code' => ['text'], 'name' => ['text'], 'ability' => ['textarea'], 'description' => ['textarea'], 'target_index' => ['number']],
                'files' => ['image', 'marker', 'model']],
            'islands' => ['title' => 'Pulau', 'model' => Models\Island::class, 'request' => Requests\IslandRequest::class, 'param' => 'island',
                'fields' => ['name' => ['text'], 'slug' => ['text'], 'sequence' => ['number'], 'level' => ['number', 1], 'description' => ['textarea'], 'map_x' => ['number', 50], 'map_y' => ['number', 50], 'is_active' => ['checkbox', true]],
                'files' => ['image']],
            'spice-cards' => ['title' => 'Kartu Rempah', 'model' => Models\SpiceCard::class, 'request' => Requests\SpiceCardRequest::class, 'param' => 'spice_card',
                'fields' => ['island_id' => ['select', null, Models\Island::orderBy('sequence')->pluck('name', 'id')->all()], 'code' => ['text'], 'name' => ['text'], 'type' => ['select', null, $enum(SpiceType::class)], 'points' => ['number', 1], 'quantity' => ['number', 1], 'description' => ['textarea'], 'fun_fact' => ['textarea']],
                'files' => ['image']],
            'ship-cards' => ['title' => 'Kartu Kapal', 'model' => Models\ShipCard::class, 'request' => Requests\ShipCardRequest::class, 'param' => 'ship_card',
                'fields' => ['code' => ['text'], 'name' => ['text'], 'category' => ['select', null, $enum(ShipCardCategory::class)], 'effect' => ['textarea'], 'cost' => ['number', 0], 'quantity' => ['number', 1]],
                'files' => ['image']],
        };
    }

    public function index(Request $request)
    {
        $c = $this->config($request);

        return view('admin.index', ['c' => $c, 'items' => $c['model']::orderBy('id')->paginate(15)]);
    }

    public function form(Request $request)
    {
        $c = $this->config($request);

        return view('admin.form', ['c' => $c, 'item' => $request->route($c['param'])]);
    }

    public function save(Request $request)
    {
        $c = $this->config($request);
        $item = $request->route($c['param']) ?? new $c['model'];
        $data = app($c['request'])->validated();
        $request->validate(collect($c['files'])->mapWithKeys(fn ($f) => [$f => ['nullable', ...self::FILES[$f][2]]])->all());

        foreach ($c['files'] as $input) {
            if ($file = $request->file($input)) {
                [$column, $folder] = self::FILES[$input];
                $old = $item->$column;
                $item->$column = $file->storeAs($folder, str()->random(24).'.'.strtolower($file->getClientOriginalExtension()), 'public');

                if ($old) {
                    Storage::disk('public')->delete($old);
                }
            }
        }

        $item->fill($data)->save();

        return redirect()->route("admin.{$c['type']}.index")->with('ok', 'Data tersimpan.');
    }

    public function destroy(Request $request)
    {
        $c = $this->config($request);
        $item = $request->route($c['param']);

        try {
            $item->delete();
        } catch (QueryException) {
            return back()->with('ok', 'Tidak bisa dihapus karena masih dipakai data lain.');
        }

        foreach ($c['files'] as $input) {
            if ($path = $item->{self::FILES[$input][0]}) {
                Storage::disk('public')->delete($path);
            }
        }

        return back()->with('ok', 'Data dihapus.');
    }

    public function mind(Request $request)
    {
        $request->validate(['mind' => ['required', 'file', 'extensions:mind', 'max:20480']]);
        $request->file('mind')->storeAs('ar', 'roles.mind', 'public');

        return back()->with('ok', 'File penanda .mind tersimpan.');
    }
}
