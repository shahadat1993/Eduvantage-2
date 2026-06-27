<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Module;
use Illuminate\Http\Request;

class ModuleController extends Controller {
    public function index(Course $course) {
        $modules = $course->modules()
            ->withCount('videos')
            ->with(['videos' => fn($q) => $q->orderBy('order')])
            ->orderBy('order')->get();
        return view('admin.modules.index', compact('course','modules'));
    }
    public function create(Course $course) { return view('admin.modules.create', compact('course')); }
    public function store(Request $request, Course $course) {
        $data = $request->validate(['title'=>'required|string|max:255','description'=>'nullable|string','order'=>'nullable|integer']);
        $data['course_id'] = $course->id;
        $data['order'] = $data['order'] ?? ($course->modules()->max('order') + 1);
        $data['is_active'] = $request->boolean('is_active', true);
        Module::create($data);
        return redirect()->route('admin.courses.modules.index',$course)->with('success','Module created!');
    }
    public function edit(Module $module) { return view('admin.modules.edit', ['module'=>$module,'course'=>$module->course]); }
    public function update(Request $request, Module $module) {
        $data = $request->validate(['title'=>'required|string|max:255','description'=>'nullable|string','order'=>'nullable|integer']);
        $data['is_active'] = $request->boolean('is_active',true);
        $module->update($data);
        return back()->with('success','Module updated!');
    }
    public function destroy(Module $module) { $c = $module->course; $module->delete(); return redirect()->route('admin.courses.modules.index',$c)->with('success','Module deleted!'); }
    public function reorder(Request $request) {
        foreach ($request->orders as $item) Module::find($item['id'])->update(['order'=>$item['order']]);
        return response()->json(['success'=>true]);
    }
}
