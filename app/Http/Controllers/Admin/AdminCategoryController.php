<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminCategoryController extends Controller
{
    public function index(Request $request)
    {
        $q        = trim((string) $request->query('q', ''));
        $kelompok = $request->query('kelompok');
        $urut     = $request->query('urut', 'koleksi');

        $query = Category::withCount('books');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")
                  ->orWhere('code', 'like', "%{$q}%")
                  ->orWhere('ddc_code', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%");
            });
        }

        if ($kelompok) {
            $query->where('kelompok', $kelompok);
        }

        if ($urut === 'nama') {
            $query->orderBy('name');
        } elseif ($urut === 'terbaru') {
            $query->orderByDesc('id');
        } else {
            $query->orderByDesc('books_count')->orderBy('name');
        }

        $categories = $query->get();

        $kelompokList = Category::select('kelompok', DB::raw('count(*) as total'))
            ->whereNotNull('kelompok')
            ->where('kelompok', '!=', '')
            ->groupBy('kelompok')
            ->orderBy('kelompok')
            ->get();

        $totalKategori = Category::count();
        $totalAktif    = Category::where('status', 'aktif')->count();
        $totalBuku     = Book::count();
        $terpadat      = Category::withCount('books')->orderByDesc('books_count')->first();

        $iconOptions = [
            'bi-terminal'         => 'Terminal / Pemrograman',
            'bi-cpu'              => 'Komputer / Hardware',
            'bi-beaker'           => 'Sains / Laboratorium',
            'bi-calculator'       => 'Matematika',
            'bi-graph-up-arrow'   => 'Bisnis / Keuangan',
            'bi-briefcase'        => 'Manajemen',
            'bi-journal-richtext' => 'Sastra',
            'bi-book'             => 'Buku Umum',
            'bi-globe-asia-australia' => 'Geografi / Sejarah',
            'bi-heart-pulse'      => 'Kesehatan',
            'bi-palette'          => 'Seni & Desain',
            'bi-translate'        => 'Bahasa',
            'bi-building'         => 'Hukum / Sosial',
            'bi-tree'             => 'Lingkungan',
        ];

        return view('admin.categories.index', compact(
            'categories', 'kelompokList', 'totalKategori', 'totalAktif',
            'totalBuku', 'terpadat', 'iconOptions', 'q', 'kelompok', 'urut'
        ));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['code'] = $data['code'] ?: $this->makeCode($data['name'], $data['ddc_code'] ?? null);

        Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$data['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, Category $category)
    {
        $data = $this->validated($request, $category->id);

        if ($data['name'] !== $category->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $category->id);
        }
        $data['code'] = $data['code'] ?: ($category->code ?: $this->makeCode($data['name'], $data['ddc_code'] ?? null));

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function destroy(Category $category)
    {
        if ($category->books()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak bisa dihapus karena masih memiliki buku. Pindahkan bukunya dulu atau ubah statusnya menjadi Nonaktif.");
        }

        $nama = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'        => ['required', 'string', 'max:100', Rule::unique('categories', 'name')->ignore($ignoreId)],
            'code'        => ['nullable', 'string', 'max:30'],
            'kelompok'    => ['nullable', 'string', 'max:60'],
            'ddc_code'    => ['nullable', 'string', 'max:20'],
            'ddc_label'   => ['nullable', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon'        => ['nullable', 'string', 'max:60'],
            'status'      => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique'   => 'Nama kategori sudah dipakai.',
        ]);
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $i = 2;

        while (Category::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }

    private function makeCode(string $name, ?string $ddc): string
    {
        $letters = preg_replace('/[^A-Za-z]/', '', Str::ascii($name));
        $prefix  = strtoupper(substr($letters, 0, 4)) ?: 'KAT';

        $num = $ddc ? preg_replace('/\D/', '', Str::before($ddc, '.')) : '';
        $num = $num !== ''
            ? str_pad(substr($num, 0, 3), 3, '0', STR_PAD_LEFT)
            : str_pad((string) ((int) Category::max('id') + 1), 3, '0', STR_PAD_LEFT);

        return "{$prefix}-{$num}";
    }
}
