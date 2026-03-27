<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware():array{
        return [
            new Middleware('permission:view roles', only: ['index', 'show']),
            new Middleware('permission:edit roles', only: ['edit', 'update']),
            new Middleware('permission:create roles', only: ['create', 'store']),
            new Middleware('permission:delete roles', only: ['destroy']),
        ];
    }
    // Index Method Shows roles page
    public function index()
    {
        $roles = Role::orderBy('created_at', 'DESC')->paginate(10);

        return view('roles.list', compact('roles'));
    }

    // Create Method
    public function create()
    {
        $permissions = Permission::orderBy('created_at', 'DESC')->get();

        return view('roles.create', [
            'permissions' => $permissions,
        ]);
    }

    // Store Method
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles|min:3',
        ]);
        if ($validator->passes()) {
            $role = Role::create([
                // Db name   Form name
                'name' => $request->name,
            ]);

            if (! empty($request->permissions)) {
                foreach ($request->permissions as $name) {
                    $role->givePermissionTo($name);
                }
            }

            return redirect()->route('roles.index')->with('success', 'Role created successfully.');
        } else {
            // Store permission logic here
            return redirect()->route('roles.create')->withInput()->withErrors($validator);
        }
    }

    // Edit Method
    public function edit($id)
    {
        $role = Role::findOrFail($id);
        $hasPermissions = $role->permissions->pluck('name');
        $permissions = Permission::orderBy('name', 'ASC')->paginate(500);

        // dd($hasPermissions);
        return view('roles.edit', compact('hasPermissions', 'permissions', 'role'));
    }

    // Index Method
    public function update(Request $request, $id)
    {

        $role = Role::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:roles,name,'.$id.',id',
        ]);

        if ($validator->passes()) {

            $role->name = $request->name;
            $role->save();

            if (! empty($request->permissions)) {
                $role->syncPermissions($request->permissions);
            } else {
                $role->syncPermissions([]);
            }

            return redirect()->route('roles.index')->with('success', 'Role updated successfully.');

        } else {
            // Store permissions logic here
            return redirect()->route('roles.edit', $id)->withInput()->withErrors($validator);
        }
    }

    // Index Method
    public function destroy(Request $request)
    {
        $id = $request->id;
        $role = Role::find($id);
        if ($role == null) {
            session()->flash('error', 'Role not found.');
            return response()->json([
                'status' => false,
            ]);
        }
        $role->delete();

        session()->flash('success', 'Role deleted successfully.');

        return response()->json([
            'status' => true,
        ]);

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
