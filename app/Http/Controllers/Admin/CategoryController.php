<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use App\Services\AuditLogger;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('type')->orderBy('name')->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();
        $data['is_public_visible'] = $request->boolean('is_public_visible');

        $category = Category::create($data);
        AuditLogger::log('category_created', $category, null, $category->toArray());

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori berhasil dibuat.');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        $data['is_public_visible'] = $request->boolean('is_public_visible');

        $old = $category->getOriginal();
        $category->update($data);
        AuditLogger::log('category_updated', $category, $old, $category->toArray());

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $old = $category->getOriginal();
        $category->delete();
        AuditLogger::log('category_deleted', $category, $old, null);

        return redirect()
            ->route('admin.categories.index')
            ->with('status', 'Kategori berhasil dihapus.');
    }
}
