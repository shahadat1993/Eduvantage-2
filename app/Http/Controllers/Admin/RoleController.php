<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller {
    public function index() { return view('admin.roles.index',['roles'=>Role::withCount('users')->with('permissions')->get()]); }
    public function create() { return view('admin.roles.create',['permissions'=>Permission::orderBy('name')->get()]); }
    public function store(Request $request) {
        $data = $request->validate(['name'=>'required|string|unique:roles,name','permissions'=>'nullable|array','permissions.*'=>'exists:permissions,id']);
        $role = Role::create(['name'=>$data['name'],'guard_name'=>'web']);
        if (!empty($data['permissions'])) $role->syncPermissions($data['permissions']);
        return redirect()->route('admin.roles.index')->with('success','Role created!');
    }
    public function edit(Role $role) { return view('admin.roles.edit',['role'=>$role->load('permissions'),'permissions'=>Permission::orderBy('name')->get()]); }
    public function update(Request $request, Role $role) {
        $data = $request->validate(['name'=>'required|string|unique:roles,name,'.$role->id,'permissions'=>'nullable|array','permissions.*'=>'exists:permissions,id']);
        $role->update(['name'=>$data['name']]);
        $role->syncPermissions($data['permissions'] ?? []);
        return back()->with('success','Role updated!');
    }
    public function destroy(Role $role) {
        if (in_array($role->name,['super-admin','admin'])) return back()->with('error','Cannot delete this role!');
        $role->delete();
        return redirect()->route('admin.roles.index')->with('success','Role deleted!');
    }
}
