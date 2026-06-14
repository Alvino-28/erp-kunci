<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubCategoryController extends Controller
{
    public function index(): View
    {
        return view('sub-categories.index', [
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'subCategories' => SubCategory::with('category')
                ->withCount('items')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sub_categories', 'name')
                    ->where('category_id', $request->integer('category_id')),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        SubCategory::create($data);

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub kategori berhasil ditambahkan.');
    }

    public function update(Request $request, SubCategory $subCategory): RedirectResponse
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sub_categories', 'name')
                    ->where('category_id', $request->integer('category_id'))
                    ->ignore($subCategory->id),
            ],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $subCategory->update($data);

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub kategori berhasil diperbarui.');
    }

    public function destroy(SubCategory $subCategory): RedirectResponse
    {
        if ($subCategory->items()->exists()) {
            return redirect()->route('sub-categories.index')
                ->with('error', 'Sub kategori tidak bisa dihapus karena sudah digunakan pada item.');
        }

        $subCategory->delete();

        return redirect()->route('sub-categories.index')
            ->with('success', 'Sub kategori berhasil dihapus.');
    }
}