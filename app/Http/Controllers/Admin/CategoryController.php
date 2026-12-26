<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories', ['categories' => Category::withCount('items')->orderBy('sort_order')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Category::create($this->validated($request));

        return back()->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $category->update($this->validated($request, $category));

        return back()->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->items()->exists()) {
            return back()->with('error', "Kategori {$category->name} masih berisi menu. Pindahkan atau hapus menunya dulu.");
        }
        $category->delete();

        return back()->with('success', "Kategori {$category->name} dihapus.");
    }

    private function validated(Request $request, ?Category $category = null): array
    {
        $request->merge(['slug' => Str::slug((string) $request->input('name'))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:60', 'regex:/[A-Za-z0-9]/', Rule::unique('categories')->ignore($category)],
            // Alamat #kategori di halaman menu dibuat dari nama, jadi harus unik juga.
            'slug' => [Rule::unique('categories')->ignore($category)],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], ['slug.unique' => 'Nama kategori ini terlalu mirip dengan yang sudah ada.']);
        unset($data['slug']);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
