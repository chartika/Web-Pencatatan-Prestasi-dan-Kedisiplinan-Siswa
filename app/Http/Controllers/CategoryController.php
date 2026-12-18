<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['it_admin', 'wali_kelas'], true), 403);
        return view('categories.index', [
            'categories' => Category::with('creator')->orderBy('type')->orderBy('name')->paginate(20),
            'isAdmin' => $request->user()->isAdmin(),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['it_admin', 'wali_kelas'], true), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(Category::TYPES)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'type.in' => 'Jenis kategori tidak valid.',
        ]);

        $category = Category::create($data + [
            'created_by' => $request->user()->id,
            'is_active' => true,
        ]);

        Audit::write('create', 'categories', "Menambahkan kategori {$category->name}.");
        return back()->with('success', 'Kategori berhasil ditambahkan dan dapat digunakan secara global.');
    }

    public function update(Request $request, Category $category)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],
        ]);
        $category->update($data);
        Audit::write('update', 'categories', "Memperbarui kategori {$category->name}.");
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, Category $category)
    {
        abort_unless($request->user()->isAdmin(), 403);

        // Periksa apakah kategori masih digunakan.
        $isUsed = DB::table('discipline_records')
            ->where('category_id', $category->id)
            ->exists();

        $isUsed = $isUsed || DB::table('achievements')
            ->where('category_id', $category->id)
            ->exists();

        $isUsed = $isUsed || DB::table('positive_behaviors')
            ->where('category_id', $category->id)
            ->exists();

        // Tolak penghapusan jika kategori masih digunakan.
        if ($isUsed) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan pada data siswa.'
            );
        }

        $categoryName = $category->name;

        DB::transaction(function () use ($category) {
            $category->delete();
        });

        Audit::write(
            'delete',
            'categories',
            "Menghapus kategori {$categoryName}."
        );

        return back()->with('success', 'Kategori berhasil dihapus.');
    }
}
