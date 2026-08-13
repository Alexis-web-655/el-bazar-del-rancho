<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:admin', new Middleware('throttle:marketplace-write', except: ['index'])];
    }

    public function index(): Response
    {
        $categories = Category::query()->withTrashed()->withCount('products')->orderBy('position')->get();

        return Inertia::render('Admin/Categories/Index', [
            'categories' => CategoryResource::collection($categories)->resolve(),
        ]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Category::query()->create($request->validated());

        return back()->with('success', 'Categoría creada correctamente.');
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return back()->with('success', 'Categoría actualizada correctamente.');
    }

    public function restore(string $category): RedirectResponse
    {
        Category::onlyTrashed()->where('slug', $category)->firstOrFail()->restore();

        return back()->with('success', 'Categoría restaurada correctamente.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->withErrors(['category' => 'No se puede eliminar una categoría que contiene productos.']);
        }

        $category->delete();

        return back()->with('success', 'Categoría eliminada correctamente.');
    }
}
