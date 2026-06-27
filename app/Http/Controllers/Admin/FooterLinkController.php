<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\FooterLink;
use App\Models\FooterSection;
use Illuminate\Http\Request;

class FooterLinkController extends Controller {
    public function create() { return view('admin.footer.create-link',['sections'=>FooterSection::orderBy('order')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['footer_section_id'=>'required|exists:footer_sections,id','label'=>'required|string|max:100','url'=>'required|string','open_new_tab'=>'boolean','order'=>'nullable|integer']);
        $data['is_active']=$request->boolean('is_active',true);
        $data['open_new_tab']=$request->boolean('open_new_tab');
        FooterLink::create($data);
        return redirect()->route('admin.footer-sections.index')->with('success','Link created!');
    }
    public function edit(FooterLink $footerLink) { return view('admin.footer.edit-link',['link'=>$footerLink,'sections'=>FooterSection::orderBy('order')->get()]); }
    public function update(Request $request, FooterLink $footerLink) {
        $data = $request->validate(['footer_section_id'=>'required|exists:footer_sections,id','label'=>'required|string|max:100','url'=>'required|string','open_new_tab'=>'boolean','order'=>'nullable|integer']);
        $data['is_active']=$request->boolean('is_active',true);
        $data['open_new_tab']=$request->boolean('open_new_tab');
        $footerLink->update($data);
        return back()->with('success','Link updated!');
    }
    public function destroy(FooterLink $footerLink) { $footerLink->delete(); return redirect()->route('admin.footer-sections.index')->with('success','Deleted!'); }
}
