<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('courses');
        if ($s = $request->get('search')) {
            $query->where('name', 'like', "%{$s}%");
        }
        $categories = $query->orderBy('order')->paginate(15)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create', ['parents' => Category::whereNull('parent_id')->orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|unique:categories,slug',
            'description' => 'nullable|string|max:1000',
            'icon'        => 'nullable|string|max:100',
            'color'       => 'nullable|string|max:20',
            'parent_id'   => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug']        = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active']   = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $data['image'] = FileUploadService::store($request->file('image'), 'categories');
        }

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Category created!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', [
            'category' => $category,
            'parents'  => Category::whereNull('parent_id')->where('id', '!=', $category->id)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'slug'        => 'nullable|string|unique:categories,slug,' . $category->id,
            'description' => 'nullable|string|max:1000',
            'icon'        => 'nullable|string|max:100',
            'color'       => 'nullable|string|max:20',
            'parent_id'   => 'nullable|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug']        = $data['slug'] ?: Str::slug($data['name']);
        $data['is_active']   = $request->boolean('is_active', true);
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            FileUploadService::delete($category->image, 'categories');
            $data['image'] = FileUploadService::store($request->file('image'), 'categories');
        }

        $category->update($data);

        return back()->with('success', 'Category updated!');
    }

    public function destroy(Category $category)
    {
        FileUploadService::delete($category->image, 'categories');
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted!');
    }

    public function toggle(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);
        return back()->with('success', 'Updated!');
    }
}
