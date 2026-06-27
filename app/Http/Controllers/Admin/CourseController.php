<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with(['category', 'instructor'])
            ->withCount(['enrollments', 'modules', 'videos']);

        if ($search = $request->get('search')) {
            $query->where('title', 'like', "%{$search}%");
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($category = $request->get('category')) {
            $query->where('category_id', $category);
        }
        if ($level = $request->get('level')) {
            $query->where('level', $level);
        }

        $sortBy  = $request->get('sort', 'created_at');
        $sortDir = $request->get('dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $courses    = $query->paginate(15)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();

        return view('admin.courses.index', compact('courses', 'categories'));
    }

    public function create()
    {
        $categories  = Category::where('is_active', true)->orderBy('name')->get();
        $instructors = User::role(['instructor', 'admin', 'super-admin'])->orderBy('name')->get();
        return view('admin.courses.create', compact('categories', 'instructors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|unique:courses,slug',
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'category_id'       => 'required|exists:categories,id',
            'instructor_id'     => 'required|exists:users,id',
            'price'             => 'required|numeric|min:0',
            'discount_price'    => 'nullable|numeric|min:0|lt:price',
            'level'             => 'required|in:beginner,intermediate,advanced,all_levels',
            'language'          => 'required|string|max:50',
            'status'            => 'required|in:draft,published,archived',
            'is_free'           => 'boolean',
            'is_featured'       => 'boolean',
            'certificate'       => 'boolean',
            'requirements'      => 'nullable|array',
            'requirements.*'    => 'nullable|string|max:255',
            'what_you_learn'    => 'nullable|array',
            'what_you_learn.*'  => 'nullable|string|max:255',
            'tags'              => 'nullable|string',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'preview_video'     => 'nullable|string|max:500',
        ]);

        $data['slug']           = $data['slug'] ?? Str::slug($data['title']);
        $data['is_free']        = $request->boolean('is_free');
        $data['is_featured']    = $request->boolean('is_featured');
        $data['certificate']    = $request->boolean('certificate');
        $data['tags']           = !empty($data['tags']) ? array_filter(array_map('trim', explode(',', $data['tags']))) : [];
        $data['requirements']   = array_values(array_filter($data['requirements'] ?? []));
        $data['what_you_learn'] = array_values(array_filter($data['what_you_learn'] ?? []));

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = FileUploadService::store($request->file('thumbnail'), 'thumbnails');
        }

        $course = Course::create($data);

        return redirect()
            ->route('admin.courses.edit', $course)
            ->with('success', 'Course created! Now add modules and videos.');
    }

    public function edit(Course $course)
    {
        $course->load(['modules.videos', 'category', 'instructor']);
        $categories  = Category::where('is_active', true)->orderBy('name')->get();
        $instructors = User::role(['instructor', 'admin', 'super-admin'])->orderBy('name')->get();
        return view('admin.courses.edit', compact('course', 'categories', 'instructors'));
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|unique:courses,slug,' . $course->id,
            'short_description' => 'nullable|string|max:500',
            'description'       => 'nullable|string',
            'category_id'       => 'required|exists:categories,id',
            'instructor_id'     => 'required|exists:users,id',
            'price'             => 'required|numeric|min:0',
            'discount_price'    => 'nullable|numeric|min:0|lt:price',
            'level'             => 'required|in:beginner,intermediate,advanced,all_levels',
            'language'          => 'required|string|max:50',
            'status'            => 'required|in:draft,published,archived',
            'is_free'           => 'boolean',
            'is_featured'       => 'boolean',
            'certificate'       => 'boolean',
            'requirements'      => 'nullable|array',
            'requirements.*'    => 'nullable|string|max:255',
            'what_you_learn'    => 'nullable|array',
            'what_you_learn.*'  => 'nullable|string|max:255',
            'tags'              => 'nullable|string',
            'thumbnail'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'preview_video'     => 'nullable|string|max:500',
        ]);

        $data['slug']           = $data['slug'] ?? Str::slug($data['title']);
        $data['is_free']        = $request->boolean('is_free');
        $data['is_featured']    = $request->boolean('is_featured');
        $data['certificate']    = $request->boolean('certificate');
        $data['tags']           = !empty($data['tags']) ? array_filter(array_map('trim', explode(',', $data['tags']))) : [];
        $data['requirements']   = array_values(array_filter($data['requirements'] ?? []));
        $data['what_you_learn'] = array_values(array_filter($data['what_you_learn'] ?? []));

        if ($request->hasFile('thumbnail')) {
            FileUploadService::delete($course->thumbnail, 'thumbnails');
            $data['thumbnail'] = FileUploadService::store($request->file('thumbnail'), 'thumbnails');
        }

        $course->update($data);

        return back()->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        FileUploadService::delete($course->thumbnail, 'thumbnails');
        $course->delete();
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted successfully!');
    }

    public function toggleStatus(Course $course)
    {
        $course->status = $course->status === 'published' ? 'draft' : 'published';
        $course->save();
        return back()->with('success', 'Course status updated!');
    }

    public function toggleFeatured(Course $course)
    {
        $course->update(['is_featured' => !$course->is_featured]);
        return back()->with('success', 'Featured status updated!');
    }
}
