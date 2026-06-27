<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\FooterSection;
use App\Models\FooterLink;
use Illuminate\Http\Request;

class FooterSectionController extends Controller {
    public function index() {
        $sections = FooterSection::with('links')->orderBy('order')->get();
        return view('admin.footer.index', compact('sections'));
    }
    public function create() { return view('admin.footer.create-section'); }
    public function store(Request $request) {
        $data = $request->validate(['title'=>'required|string|max:100','order'=>'nullable|integer']);
        $data['is_active'] = $request->boolean('is_active',true);
        FooterSection::create($data);
        return redirect()->route('admin.footer-sections.index')->with('success','Section created!');
    }
    public function edit(FooterSection $footerSection) { return view('admin.footer.edit-section',['section'=>$footerSection]); }
    public function update(Request $request, FooterSection $footerSection) {
        $data = $request->validate(['title'=>'required|string|max:100','order'=>'nullable|integer']);
        $data['is_active'] = $request->boolean('is_active',true);
        $footerSection->update($data);
        return back()->with('success','Section updated!');
    }
    public function destroy(FooterSection $footerSection) { $footerSection->delete(); return redirect()->route('admin.footer-sections.index')->with('success','Deleted!'); }
    public function toggle(FooterSection $section) { $section->update(['is_active'=>!$section->is_active]); return back()->with('success','Updated!'); }
}
