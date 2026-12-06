<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    public function show(Category $category): View
    {
        $products = $category->products()
            ->with(['category', 'supplier', 'user'])
            ->orderBy('name')
            ->paginate(9);

        return view('categories.show', compact('category', 'products'));
    }

    public function create(): View
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', "Category \"{$category->name}\" created.");
    }

    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()
            ->route('categories.index')
            ->with('success', "Category \"{$category->name}\" updated.");
    }

    public function destroy(Category $category): RedirectResponse
    {
        try {
            $name = $category->name;
            $category->delete();

            return redirect()
                ->route('categories.index')
                ->with('success', "Category \"{$name}\" deleted.");
        } catch (QueryException) {
            return back()->with('error', "Cannot delete \"{$category->name}\" while products still belong to it (protected by restrictOnDelete).");
        }
    }
}
