<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Support\Facades\Schema;

class FoodController extends Controller
{
    public function index()
    {
        try {
            if (Schema::hasTable('menus')) {
                Menu::seedIfEmpty();

                $hasGambar = Schema::hasColumn('menus', 'gambar');
                $columns = $hasGambar
                    ? ['nama', 'harga', 'kategori', 'gambar']
                    : ['nama', 'harga', 'kategori'];

                $dataMenu = Menu::where('tersedia', true)
                    ->orderBy('id')
                    ->get($columns)
                    ->map(static function (Menu $menu) use ($hasGambar) {
                        return [
                            'nama' => $menu->nama,
                            'harga' => $menu->harga,
                            'kategori' => $menu->kategori,
                            'gambar_url' => $hasGambar ? Menu::resolveImageUrl($menu->gambar) : null,
                        ];
                    })
                    ->toArray();

                return view('daftar_menu', compact('dataMenu'));
            }
        } catch (\Throwable $e) {
            // Fallback ke daftar default jika database belum dikonfigurasi/migrasi
        }

        $dataMenu = Menu::defaultItems();

        return view('daftar_menu', compact('dataMenu'));
    }
}
