<?php

namespace App\Http\Controllers;

use App\Models\Menu;

class FoodController extends Controller
{
    public function index()
    {
        try {
            $rows = Menu::where('tersedia', true)
                ->orderBy('id')
                ->get(['nama', 'harga', 'kategori', 'gambar']);

            if ($rows->isEmpty() && Menu::count() === 0) {
                Menu::seedIfEmpty();
                $rows = Menu::where('tersedia', true)
                    ->orderBy('id')
                    ->get(['nama', 'harga', 'kategori', 'gambar']);
            }

            $dataMenu = $rows->map(static function (Menu $menu) {
                return [
                    'nama' => $menu->nama,
                    'harga' => $menu->harga,
                    'kategori' => $menu->kategori,
                    'gambar_url' => Menu::resolveImageUrl($menu->gambar),
                ];
            })->toArray();

            return view('daftar_menu', compact('dataMenu'));
        } catch (\Throwable $e) {
            // Fallback ke daftar default jika database belum dikonfigurasi/migrasi
        }

        $dataMenu = Menu::defaultItems();

        return view('daftar_menu', compact('dataMenu'));
    }
}
