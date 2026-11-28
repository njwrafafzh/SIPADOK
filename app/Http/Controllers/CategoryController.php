<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori.
     */
    public function index()
    {
        $categories = Category::latest()->get();
        $subcategories = Subcategory::orderBy('name')->get();

        return view('categories.index', compact('categories', 'subcategories'));
    }

    /**
     * Menampilkan form tambah kategori.
     */
    public function create()
    {
        return view('categories.create');
    }

    /**
     * Menyimpan subkategori bidang baru.
     */
    public function storeSubcategory(Request $request)
    {
        $request->merge([
            'name' => trim((string) $request->input('name')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:subcategories,name'],
        ], [
            'name.required' => 'Nama subkategori wajib diisi.',
            'name.max' => 'Nama subkategori maksimal 100 karakter.',
            'name.unique' => 'Subkategori tersebut sudah tersedia.',
        ]);

        $subcategory = Subcategory::create($validated);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create_subcategory',
            'description' => 'Menambahkan subkategori bidang "' . $subcategory->name . '".',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Subkategori berhasil ditambahkan.');
    }

    /**
     * Menghapus subkategori yang belum digunakan dokumen.
     */
    public function destroySubcategory(Request $request, Subcategory $subcategory)
    {
        if (Document::where('subcategory', $subcategory->name)->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Subkategori "' . $subcategory->name . '" tidak dapat dihapus karena sudah digunakan dokumen.');
        }

        $name = $subcategory->name;
        $subcategory->delete();

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete_subcategory',
            'description' => 'Menghapus subkategori bidang "' . $name . '".',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Subkategori berhasil dihapus.');
    }

    /**
     * Menyimpan kategori baru.
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validasi
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_file_size_mb' => 'required|integer|min:1',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',

            'description.string' => 'Deskripsi harus berupa teks.',

            'max_file_size_mb.required' => 'Maksimal ukuran file wajib diisi.',
            'max_file_size_mb.integer' => 'Maksimal ukuran file harus berupa angka.',
            'max_file_size_mb.min' => 'Maksimal ukuran file minimal 1 MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Simpan kategori
        |--------------------------------------------------------------------------
        */

        $category = Category::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'max_file_size_mb' => $validated['max_file_size_mb'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Activity Log - Tambah Kategori
        |--------------------------------------------------------------------------
        */

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'create_category',
            'description' =>
                'Menambahkan kategori "' . $category->name .
                '" dengan batas file ' .
                $category->max_file_size_mb . ' MB.',
            'ip_address' => $request->ip(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil ditambahkan.'
            );
    }

    /**
     * Menampilkan form edit kategori.
     */
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    /**
     * Mengubah kategori.
     */
    public function update(Request $request, Category $category)
    {
        /*
        |--------------------------------------------------------------------------
        | Validasi
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'max_file_size_mb' => 'required|integer|min:1',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.string' => 'Nama kategori harus berupa teks.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',

            'description.string' => 'Deskripsi harus berupa teks.',

            'max_file_size_mb.required' => 'Maksimal ukuran file wajib diisi.',
            'max_file_size_mb.integer' => 'Maksimal ukuran file harus berupa angka.',
            'max_file_size_mb.min' => 'Maksimal ukuran file minimal 1 MB.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Simpan nama lama untuk log
        |--------------------------------------------------------------------------
        */

        $oldName = $category->name;

        /*
        |--------------------------------------------------------------------------
        | Update kategori
        |--------------------------------------------------------------------------
        */

        $category->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'max_file_size_mb' => $validated['max_file_size_mb'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Activity Log - Edit Kategori
        |--------------------------------------------------------------------------
        */

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'update_category',
            'description' =>
                'Mengedit kategori "' .
                $oldName .
                '" menjadi "' .
                $category->name .
                '" dengan batas file ' .
                $category->max_file_size_mb .
                ' MB.',
            'ip_address' => $request->ip(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }

    /**
     * Menghapus kategori.
     */
    public function destroy(Request $request, Category $category)
    {
        /*
        |--------------------------------------------------------------------------
        | Simpan nama sebelum dihapus
        |--------------------------------------------------------------------------
        */

        $categoryName = $category->name;

        /*
        |--------------------------------------------------------------------------
        | Hapus kategori
        |--------------------------------------------------------------------------
        */

        $category->delete();

        /*
        |--------------------------------------------------------------------------
        | Activity Log - Hapus Kategori
        |--------------------------------------------------------------------------
        */

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'delete_category',
            'description' =>
                'Menghapus kategori "' .
                $categoryName .
                '"',
            'ip_address' => $request->ip(),
        ]);

        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil dihapus.'
            );
    }
}
