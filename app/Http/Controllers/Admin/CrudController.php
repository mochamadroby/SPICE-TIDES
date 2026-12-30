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
        'model' => ['model_path', 'models', ['file', 'extensions:glb', 'max:204800']],
    ];

    // fields: column => [label, input type, default, options]; columns: heading => closure
    private function config(Request $request): array
    {
        $type = explode('.', $request->route()->getName())[1];
        $enum = fn (string $class) => collect($class::cases())->mapWithKeys(fn ($c) => [$c->value => str($c->name)->headline()->value()])->all();
        $islands = fn () => Models\Island::orderBy('sequence')->pluck('name', 'id')->all();

        return ['type' => $type] + match ($type) {
            'role-cards' => ['title' => 'Peran', 'model' => Models\RoleCard::class, 'request' => Requests\RoleCardRequest::class, 'param' => 'role_card', 'order' => 'sort',
                'columns' => ['Nama' => fn ($r) => $r->name, 'Kapan dipakai' => fn ($r) => $r->timing, 'Marker AR' => fn ($r) => $r->marker_image_path ? 'Terpasang' : 'Belum ada'],
                'fields' => ['code' => ['Kode', 'text'], 'name' => ['Nama peran', 'text'], 'timing' => ['Kapan dipakai', 'text'], 'ability' => ['Kemampuan', 'textarea'], 'description' => ['Kutipan', 'textarea'], 'tips' => ['Tips (satu per baris)', 'textarea'], 'sort' => ['Urutan', 'number', 0]],
                'files' => ['image' => 'Gambar karakter', 'marker' => 'Marker AR', 'model' => 'Model 3D (.glb)']],
            'ship-cards' => ['title' => 'Kartu Dek', 'model' => Models\ShipCard::class, 'request' => Requests\ShipCardRequest::class, 'param' => 'ship_card', 'order' => 'code',
                'columns' => ['Nama' => fn ($r) => $r->name, 'Efek' => fn ($r) => $r->effect, 'Jumlah' => fn ($r) => $r->quantity],
                'fields' => ['code' => ['Kode', 'text'], 'name' => ['Nama kartu', 'text'], 'category' => ['Kategori', 'select', null, $enum(ShipCardCategory::class)], 'effect' => ['Efek', 'textarea'], 'cost' => ['Biaya', 'number', 0], 'quantity' => ['Jumlah', 'number', 1]],
                'files' => ['image' => 'Gambar kartu']],
            'obstacles' => ['title' => 'Rintangan Dadu', 'model' => Models\Obstacle::class, 'request' => Requests\ObstacleRequest::class, 'param' => 'obstacle', 'order' => 'face',
                'columns' => ['Sisi' => fn ($r) => $r->face, 'Rintangan' => fn ($r) => $r->name, 'Dilawan dengan' => fn ($r) => $r->counter],
                'fields' => ['face' => ['Sisi dadu (1–6)', 'number'], 'name' => ['Rintangan', 'text'], 'counter' => ['Dilawan dengan', 'text']],
                'files' => []],
            'islands' => ['title' => 'Pulau', 'model' => Models\Island::class, 'request' => Requests\IslandRequest::class, 'param' => 'island', 'order' => 'sequence',
                'columns' => ['Urutan' => fn ($r) => $r->sequence, 'Nama' => fn ($r) => $r->name, 'Dadu' => fn ($r) => $r->level],
                'fields' => ['name' => ['Nama pulau', 'text'], 'slug' => ['Slug', 'text'], 'sequence' => ['Urutan', 'number'], 'level' => ['Dadu rintangan', 'number', 1], 'description' => ['Deskripsi', 'textarea'], 'is_active' => ['Aktif', 'checkbox', true]],
                'files' => ['image' => 'Gambar pulau']],
            'spice-cards' => ['title' => 'Nilai Rempah', 'model' => Models\SpiceCard::class, 'request' => Requests\SpiceCardRequest::class, 'param' => 'spice_card', 'order' => 'code',
                'columns' => ['Nama' => fn ($r) => $r->name, 'Pulau' => fn ($r) => $r->island?->name, 'Poin' => fn ($r) => $r->points, 'Jumlah' => fn ($r) => $r->quantity],
                'fields' => ['island_id' => ['Pulau', 'select', null, $islands()], 'code' => ['Kode', 'text'], 'name' => ['Nama', 'text'], 'type' => ['Jenis', 'select', null, $enum(SpiceType::class)], 'points' => ['Poin', 'number', 1], 'quantity' => ['Jumlah', 'number', 2]],
                'files' => []],
        };
    }

    // One screen serves the list, the create form and the edit form.
    public function index(Request $request)
    {
        return $this->screen($request);
    }

    public function form(Request $request)
    {
        return $this->screen($request);
    }

    private function screen(Request $request)
    {
        $c = $this->config($request);
        $search = (string) $request->string('q');
        $items = $c['model']::query()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy($c['order'])->paginate(10)->withQueryString();
        $item = $request->route($c['param']);

        return view('admin.index', [
            'c' => $c, 'items' => $items, 'item' => $item, 'search' => $search,
            'editing' => $item !== null || str($request->route()->getName())->endsWith('.create'),
        ]);
    }

    public function save(Request $request)
    {
        $c = $this->config($request);
        $item = $request->route($c['param']) ?? new $c['model'];
        $data = app($c['request'])->validated();
        $request->validate(collect($c['files'])->mapWithKeys(fn ($label, $f) => [$f => ['nullable', ...self::FILES[$f][2]]])->all());

        foreach (array_keys($c['files']) as $input) {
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

        foreach (array_keys($c['files']) as $input) {
            if ($path = $item->{self::FILES[$input][0]}) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()->route("admin.{$c['type']}.index")->with('ok', 'Data dihapus.');
    }
}
