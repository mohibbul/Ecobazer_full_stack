<?php

namespace App\Http\Controllers\Backend\RolePermission;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use SweetAlert2\Laravel\Swal;

class RolePermissionController extends Controller
{
    //createUser
    public function createUser(){
        return view('backend.rolePermission.createUser');
    }

    // store user
    public function storeUser(Request $request){
        // dd($request->all());
        $request->validate([
            'user_image' => 'max:2000|mimes:jpg,png,webp',
            'user_name' => 'required',
            'user_email' => 'required|email',
            'user_password' => 'required|min:5',
        ]);

        if($request->user_password != $request->user_password_confirm){
            return back()->with('password_mismatch', 'password and confirm password does not match');
        }

        $userInfo = new User();

        if($request->hasFile('user_image')){
            $image = $request->file('user_image');
            $imageName = 'user-'. time().'.'.$image->getClientOriginalExtension();
           $image->storeAs('profileImage', $imageName, 'public');
            $userInfo->profile_image = $imageName;
        }
        $userInfo->name = $request->user_name;
        $userInfo->email = $request->user_email;
        $userInfo->password = Hash::make($request->user_password);
        $userInfo->save();
        Swal::success([
            'title' => 'profile saved Successfully',
        ]);
        return back();
    }

    // list Users
    public function listUsers(){
        $users = User::latest()->get();
        return view('backend.rolePermission.listUser', compact('users'));
    }

    // edit user
    public function editUsers($id){
        $editUser = User::find($id);
        return view('backend.rolePermission.editUser', compact('editUser'));

    }
    // update user
    public function updateUsers(Request $request, $id){
        $request->validate([
            'user_name' => 'required',
            'user_email' => 'required|email',
            'user_password' => 'required|min:5',
        ]);

        if($request->user_password != $request->user_password_confirm){
            return back()->with('password_mismatch', 'password and confirm password does not match');
        }

        $userInfo = User::find($id);

        if($request->hasFile('user_image')){
            $image = $request->file('user_image');
            $imageName = 'user-'. time().'.'.$image->getClientOriginalExtension();
           $image->storeAs('profileImage', $imageName, 'public');
            $userInfo->profile_image = $imageName;
        }
        $userInfo->name = $request->user_name;
        $userInfo->email = $request->user_email;
        $userInfo->password = Hash::make($request->user_password);
        $userInfo->save();
        Swal::success([
            'title' => 'profile Updated Successfully',
        ]);
        return back();
    }

//delete users
    public function deleteUsers($id){
        User::find($id)->delete();
        Swal::success([
            'title' => 'profile Deleted Successfully',
        ]);
        return back();

    }

// crate role
    public function createRole(){
        return view('backend.rolePermission.createRole');
    }

    // store role
    public function storeRole(Request $request){
        // dd($request->all());
       $role = new Role();
       $role->name = $request->role_name;
       $role->guard_name = 'web';
       $role->save();
       Swal::success([
        'title' => 'Role Created Successfully',
       ]);
       return back();


    }
// role list
    public function roleList($id){
        $user = User::find($id);
        $roles = Role::latest()->get();
        return view('backend.rolePermission.roleList', compact('roles', 'user'));
    }
// role list store
    public function roleListStore(Request $request){
        $user = User::find($request->user_id);
        $user->syncRoles($request->roles);
        Swal::success([
            'title' => 'Role Assigned Successfully',
        ]);
        return back();
    }

    // all roles
    public function allRoles(){
        $roles = Role::latest()->get();
        return view('backend.rolePermission.allRole', compact('roles'));
    }
    // all permissions
    public function allPermissions($id){
        $role = Role::find($id);
        $permissions = Permission::latest()->get();
        return view('backend.rolePermission.permissions', compact('permissions', 'role'));
    }
    // permission store
    public function PermissionStore(Request $request){
        
        $role = Role::find($request->role_id);
        $role->syncPermissions($request->permissions);
        Swal::success([
            'title' => 'Permissions Assigned Successfully',
        ]);
        return back();
    }

}


