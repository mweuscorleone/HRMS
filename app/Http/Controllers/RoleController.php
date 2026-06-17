<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
    //create user's role

    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|unique:roles,name',
            'status' => 'sometimes|boolean' 
    
        ],
        [
            'name.unique' => 'role already exists please try again'
        ]);

        $role = Role::create([
                'name'  => $request->name,
                'status' => $request->status ?? true
        ]);


        return response()->json([
            'status'  => true,
            'message' => 'role created successfully!',
            'data'    => $role
        ], 201);
    }

    //updating user's role

    public function update(Request $request, $id){
        $role = Role::find($id);

        if(!$role){
            return response()->json([
                'status'  => false,
                'message' => 'role not found'
            ], 404);
        }
        $fields = $request->validate([
            'name' => 'sometimes|string|uniqe:roles,name',
            'status' => 'sometimes|boolean' 
    
        ],
        [
            'name.unique' => 'role already exists please try again'
        ]);

        $role->update($fields);


        return response()->json([
            'status'  => true,
            'message' => 'role updated successfully!',
            'updated fields'    => array_keys($fields)
        ], 200);
    }

    //change user's role status

    public function changeStatus($id){
        $role = Role::find($id);

        if(!$role){
            return response()->json([
                'status' => false,
                'message' => 'user\'s role is not found'

            ], 404);
        }
    

        if($role->status){
            DB::table('roles')->where('id', $role->id)->update(['status' => false]);

            return response()->json([
                'status' => true,
                'message' => 'user\'s role deactivated successfully!'
            ], 200);
        }

        DB::table('roles')->where('id', $role->id)->update(['status', true]);

        return response()->json([
            'status'  => true,
            'message' => 'role activated successfully!'
        ], 200);
    }

    //deleting user's role
    public function destroy(Request $request, $id){

        $role = Role::find($id);

        if(!$role){
            return response()->json([
                'status'  => false,
                'message' => 'role not found'
            ], 404);
        }
        

        $role->delete();


        return response()->json([
            'status'  => true,
            'message' => 'user\'s role deleted successfully!',
           
        ], 200);
    }

    //get user's roles list

    public function index(Request $request){
        $request->validate([
            'name'   => ['nullable', 'string'],
            'status' => ['nullable','in:active,inactive']
        ]);

        $query = Role::query();
        if($request->status === 'active'){
            $query->where('status', true);
        }
        if($request->status === 'inactive'){
            $query->where('status', false);
        }
        if($request->filled('name')){
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        $roles = $query->get()->map(function ($role){
            return [
                    'RoleID' => $role->id,
                    'Role' => $role->name,
                    'Status' => $role->status ? "active" : "inactive",
                    'created_at'=> Carbon::parse($role->created_at)->format('Y-m-d H:i:s')
            ];
        });

        if($roles->isEmpty()){
            return response()->json([
                'status'  => false,
                'message' => 'NO user\'s role dat found'
            ], 200);
        }

        return response()->json([
            'status' => true,
            'count'  => $roles->count(),
            'data'   => $roles
        ], 200);

    }

}

