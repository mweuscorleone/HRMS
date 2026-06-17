<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Permission;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PermissionController extends Controller
{
    //create user's permission

    public function store(Request $request){
        $request->validate([
            'name'  => 'required|string|max:255|unique:permissions,name',
            'status'  => 'sometimes|boolean'
        ],
        [
            'name.unique'  => 'permission already exist please try again'
        ]);

        $permission = Permission::create([
                        'name' => $request->name,
                        'status' => $request->status ?? true
        ]);

        return response()->json([
            'status'  => true,
            'messasge' => 'user\'s permission created successfully!',
            'data'   => $permission
        ], 201);
    }

    //updating user's permission

    public function update(Request $request, $id){
        $permission = Permission::find($id);

        if(!$permission){
            return response()->json([
                'status' => false,
                'message' => 'No permission data found'
            ], 404);
        }
        $fields = $request->validate([
            'name'  => 'sometimes|string',
            'status' => 'nullable|boolean'
        ]);

        $permission->update($fields);


        return response()->json([
            'status' => true,
            'message' => 'user\'s permission updated successfully!',
            'updated fields' => array_keys($fields)
        ], 200);
    }

    //deleting user's permission

      public function destroy($id){
        $permission = Permission::find($id);

        if(!$permission){
            return response()->json([
                'status' => false,
                'message' => 'No permission data found'
            ], 404);
        }
       

        $permission->delete();


        return response()->json([
            'status' => true,
            'message' => 'user\'s permission deleted successfully!'
        ], 200);
       

    }

    //change status of user's permission

    public function updateStatus($id){
        $permission = Permission::find($id);

        if(!$permission){
            return response()->json([
                'status' => false,
                'message' => 'No permission data found'
            ], 404);
        }

        if($permission->status){
            DB::table('permissions')->where('id', $permission->id)->update(['status' => false]);

            return response()->json([
                'status' => true,
                'message' => 'user\'s permission deactivated successfully!'
            ], 200);
        }
        DB::table('permission')->where('id', $permission->id)->update(['status', true]);

        return response()->json([
            'status' => true,
            'message' => 'user\'s permission activated successfully!'
        ], 200);

    }

    //geting all user's permission

    public function index(Request $request){
        $request->validate([
            'name'  => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive']
        ]);
        

        $query  = Permission::query();

        if($request->status === 'active'){
            $query->where('status', true);
        }
        if($request->status === 'inactive'){
            $query->where('status',false);
        }
        if($request->filled('name')){
            $query->where('name', 'like', '%' . $request->name . '%');
        }


        $permissions = $query->get()->map(function($data){
                return [
                    'permission id' => $data->id,
                    'peermission'   => $data->name,
                    'permission status' => $data->status ? "active" : "inactive",
                    'created at'     => Carbon::parse($data->created_at)->format('Y-m-d H:i:s'),
                    'updated at' => Carbon::parse($data->updated_at)->format('Y-m-d H:i:s')

                ];
        });

        if($permissions->isEmpty()){
            return response()->json([
                'status' => false,
                'message' => 'No user\'s permission data found'
            ], 200);
        }

        return response()->json([
            'status' => true,
            'count'  => $permissions->count(),
            'data'   => $permissions
        ], 200);
    }
}
