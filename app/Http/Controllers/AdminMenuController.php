<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMenuController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('snacker_admin_logged_in')) {
            return redirect()->route('admin.menus.index');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::lower($credentials['username']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => "Terlalu banyak percobaan gagal. Coba lagi dalam {$seconds} detik."]);
        }

        $expectedUser = (string) config('snacker.admin_username');
        $expectedPass = (string) config('snacker.admin_password');

        $validUser = hash_equals($expectedUser, $credentials['username']);
        $validPass = hash_equals($expectedPass, $credentials['password']);

        if (!$validUser || !$validPass) {
            RateLimiter::hit($throttleKey, 300);

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Username atau password salah.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        $request->session()->put('snacker_admin_logged_in', true);

        return redirect()->route('admin.menus.index');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'Kamu sudah keluar dari halaman admin.');
    }

    public function redirectToIndex(): RedirectResponse
    {
        return redirect()->route('admin.menus.index');
    }

    public function index(Request $request): View
    {
        $dbError = null;
        $menus = collect();
        $counts = [
            'total' => 0,
            'makanan' => 0,
            'cemilan' => 0,
            'minuman' => 0,
            'tersedia' => 0,
            'habis' => 0,
        ];

        try {
            $allMenus = Menu::orderBy('id')->get();
            if ($allMenus->isEmpty()) {
                Menu::seedIfEmpty();
                $allMenus = Menu::orderBy('id')->get();
            }

            $counts = [
                'total' => $allMenus->count(),
                'makanan' => $allMenus->where('kategori', 'makanan')->count(),
                'cemilan' => $allMenus->where('kategori', 'cemilan')->count(),
                'minuman' => $allMenus->where('kategori', 'minuman')->count(),
                'tersedia' => $allMenus->where('tersedia', true)->count(),
                'habis' => $allMenus->where('tersedia', false)->count(),
            ];

            $kategori = $request->query('kategori', 'semua');
            $search = trim((string) $request->query('q', ''));

            $menus = $allMenus->filter(function (Menu $menu) use ($kategori, $search) {
                $matchCat = $kategori === 'semua' || $menu->kategori === $kategori;
                $matchSearch = $search === '' || str_contains(strtolower($menu->nama), strtolower($search));

                return $matchCat && $matchSearch;
            });
        } catch (\Throwable $e) {
            try {
                if (!Schema::hasTable('menus') || !Schema::hasColumn('menus', 'gambar')) {
                    Artisan::call('migrate', ['--force' => true]);
                    Menu::seedIfEmpty();
                    $allMenus = Menu::orderBy('id')->get();
                    $counts = [
                        'total' => $allMenus->count(),
                        'makanan' => $allMenus->where('kategori', 'makanan')->count(),
                        'cemilan' => $allMenus->where('kategori', 'cemilan')->count(),
                        'minuman' => $allMenus->where('kategori', 'minuman')->count(),
                        'tersedia' => $allMenus->where('tersedia', true)->count(),
                        'habis' => $allMenus->where('tersedia', false)->count(),
                    ];
                    $menus = $allMenus;
                } else {
                    $dbError = 'Database belum terhubung atau tabel belum siap (' . $e->getMessage() . ').';
                }
            } catch (\Throwable $inner) {
                $dbError = 'Database belum terhubung atau tabel belum siap (' . $inner->getMessage() . ').';
            }
        }

        return view('admin.menus', [
            'menus' => $menus,
            'counts' => $counts,
            'activeKategori' => $request->query('kategori', 'semua'),
            'searchQuery' => (string) $request->query('q', ''),
            'dbError' => $dbError,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMenu($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->saveMenuImage($request->file('gambar'));
        }

        Menu::create($data);

        return redirect()->route('admin.menus.index')
            ->with('success', "Menu \"{$data['nama']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, int $menuId): RedirectResponse
    {
        $menu = Menu::find($menuId);
        if (!$menu) {
            return redirect()->route('admin.menus.index')
                ->with('warning', 'Menu tidak ditemukan atau sudah dihapus.');
        }

        $data = $this->validateMenu($request);

        if ($request->boolean('hapus_gambar')) {
            $this->deleteLocalImage($menu->gambar);
            $data['gambar'] = null;
        }

        if ($request->hasFile('gambar')) {
            $this->deleteLocalImage($menu->gambar);
            $data['gambar'] = $this->saveMenuImage($request->file('gambar'));
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')
            ->with('success', "Menu \"{$menu->nama}\" berhasil diperbarui.");
    }

    public function toggle(int $menuId): RedirectResponse
    {
        $menu = Menu::find($menuId);
        if (!$menu) {
            return redirect()->route('admin.menus.index')
                ->with('warning', 'Menu tidak ditemukan atau sudah dihapus.');
        }

        $menu->tersedia = !$menu->tersedia;
        $menu->save();

        $statusText = $menu->tersedia ? 'Tersedia' : 'Habis';

        return redirect()->route('admin.menus.index')
            ->with('success', "Status \"{$menu->nama}\" diubah menjadi {$statusText}.");
    }

    public function destroy(int $menuId): RedirectResponse
    {
        $menu = Menu::find($menuId);
        if (!$menu) {
            return redirect()->route('admin.menus.index')
                ->with('info', 'Menu tersebut sudah dihapus sebelumnya.');
        }

        $nama = $menu->nama;
        $this->deleteLocalImage($menu->gambar);
        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', "Menu \"{$nama}\" berhasil dihapus.");
    }

    private function validateMenu(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'harga' => ['required', 'integer', 'min:100', 'max:10000000'],
            'kategori' => ['required', 'in:makanan,cemilan,minuman'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'tersedia' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama menu wajib diisi.',
            'harga.required' => 'Harga menu wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka.',
            'harga.min' => 'Harga minimal Rp 100.',
            'kategori.required' => 'Kategori menu wajib dipilih.',
            'kategori.in' => 'Kategori harus makanan, cemilan, atau minuman.',
            'gambar.image' => 'File foto harus berupa gambar.',
            'gambar.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran foto menu maksimal 5 MB.',
        ]);

        unset($validated['gambar']);
        $validated['nama'] = trim($validated['nama']);
        $validated['tersedia'] = $request->boolean('tersedia');

        return $validated;
    }

    private function saveMenuImage($file): string
    {
        if ($imgbbKey = config('snacker.imgbb_key')) {
            $res = Http::timeout(20)->asForm()->post('https://api.imgbb.com/1/upload', [
                'key' => $imgbbKey,
                'image' => base64_encode(file_get_contents($file->getRealPath())),
            ]);
            if ($res->successful() && $res->json('data.url')) {
                return $res->json('data.url');
            }
        }

        $cloudName = config('snacker.cloudinary_cloud_name');
        $uploadPreset = config('snacker.cloudinary_upload_preset');
        if ($cloudName && $uploadPreset) {
            $res = Http::timeout(20)
                ->attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
                ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                    'upload_preset' => $uploadPreset,
                ]);
            if ($res->successful() && $res->json('secure_url')) {
                return $res->json('secure_url');
            }
        }

        $dir = public_path('uploads/menu');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'menu_' . date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($dir, $filename);

        return 'uploads/menu/' . $filename;
    }

    private function deleteLocalImage(?string $gambar): void
    {
        if (!$gambar || !str_starts_with($gambar, 'uploads/menu/')) {
            return;
        }

        $fullPath = public_path($gambar);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
