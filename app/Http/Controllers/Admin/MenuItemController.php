<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    private const UPLOAD_DIR = 'uploads/menu';

    public function index(): View
    {
        return view('admin.menu.index', [
            'categories' => Category::with('items')->orderBy('sort_order')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->form(new MenuItem([
            'is_available' => true, 'category_id' => $request->integer('kategori') ?: null,
        ]));
    }

    public function store(Request $request): RedirectResponse
    {
        $item = MenuItem::create($this->validated($request));

        return redirect()->route('admin.menu.index')->with('success', "{$item->name} ditambahkan.");
    }

    public function edit(MenuItem $item): View
    {
        return $this->form($item);
    }

    public function update(Request $request, MenuItem $item): RedirectResponse
    {
        $old = $item->image;
        $item->update($this->validated($request));

        if ($old !== $item->image) {
            $this->deleteUpload($old);
        }

        return redirect()->route('admin.menu.index')->with('success', "{$item->name} diperbarui.");
    }

    public function destroy(MenuItem $item): RedirectResponse
    {
        $item->delete();
        $this->deleteUpload($item->image);

        return redirect()->route('admin.menu.index')->with('success', "{$item->name} dihapus.");
    }

    private function form(MenuItem $item): View
    {
        return view('admin.menu.form', ['item' => $item, 'categories' => Category::orderBy('sort_order')->get()]);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $photo = $data['photo'] ?? null;
        unset($data['photo']);

        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_available'] = $request->boolean('is_available');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($photo) {
            $name = $photo->hashName(); // nama acak, ekstensi ditentukan dari isi file
            $photo->move(public_path(self::UPLOAD_DIR), $name);
            $data['image'] = self::UPLOAD_DIR.'/'.$name;
        } elseif ($request->boolean('remove_photo')) {
            $data['image'] = null;
        }

        return $data;
    }

    /** Hanya menghapus hasil upload, bukan foto bawaan di public/assets. */
    private function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, self::UPLOAD_DIR.'/')) {
            File::delete(public_path($path));
        }
    }
}
