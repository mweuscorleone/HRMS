<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DepartmentController extends Controller
{
    //create new department

    public function store(Request $request){
        $request->validate([
            'department_name'  => 'required|string|unique:departments,department_name',
            'description' => 'nullable|string'
        ]);

        $latestDepartment = Department::latest('department_id')->value('department_id');

        $nextDepartment = $latestDepartment ? $latestDepartment + 1 : 1;

        $code  = 'DEPT'  . str_pad($nextDepartment, 2, '0', STR_PAD_LEFT);

        $department = Department::create([
                        'department_name' => $request->department_name,
                        'department_code' => $code,
                        'description'   => $request->description ?? null,
                        'created_by'   => $request->user()->id
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Department created successfully!',
            'department'  => $department
        ], 201);

    }

    //update existing department
    public function update(Request $request, $id){
        $department = DB::table('departments')->where('department_id', $id)->first();
        if(!$department){
            return response()->json([
                'status'  => 'error',
                'message'  => 'No department found matching to you choice'
            ], 404);
        }
        $request->validate([
            'department_name' => 'sometimes|string',
            'description' => 'sometimes|string',
        ]);

        DB::table('departments')->where('department_id', $department->department_id)->update([
            'department_name'  => $request->department_name ?? $department->department_name,
            'description'   => $request->decription ?? $department->description,
            'updated_by'    => $request->user()->id
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Department updated successfully!',
            'updated fields'  => array_keys($request->all())
        ], 200);



    }

    //active or deactivate department 

    public function changeStatus(Request $request, $id){
        $department = DB::table('departments')->where('department_id', $id)->first();
        if(!$department){
            return response()->json([
                'status'  => 'error',
                'message'  => 'No department found matching to you choice'
            ], 404);
        }

        if($department->status){
            DB::table('departments')->where('department_id', $department->department_id)->update([
                'status' => false,
                'updated_by' => $request->user()->id,
                'updated_at' => now()
            ]);

            return response()->json([
                'status'  => 'success',
                'messge' => 'Department deactivated successfully!'
            ], 200);
        }

       DB::table('departments')->where('department_id', $department->department_id)->update([
                'status' => true,
                'updated_by' => $request->user()->id,
                'updated_at' => now()
            ]);
        return response()->json([
                'status'  => 'success',
                'messge' => 'Department activated successfully!'
            ], 200);


    }

    //delete existing department
    public function destroy($id){
        $department = DB::table('departments')->where('department_id', $id)->first();
        if(!$department){
            return response()->json([
                'status'  => 'error',
                'message'  => 'No department found matching to you choice'
            ], 404);
        }
       
        DB::table('departments')->where('department_id', $department->department_id)->delete();

        return response()->json([
                'status'  => 'success',
                'messge' => 'Department deleted successfully!'
            ], 200);


    }

    //get all departments

    public function index(Request $request){
        $request->validate([
            'name' => ['nullable', 'string'],
            'code'  => ['nullable', 'string'],
            'status' => ['nullable', 'in:active,inactive'],
            'created_by' => ['nullable', 'string'],
            'updated_by' => ['nullable', 'string']
        ]);

        $query = Department::with(['creator', 'updator']);

        //filter by deparment name

        if($request->filled('name')){
            $query->where('deparment_name', 'like', '%' . $request->name . '%');
        }

        //filter by department code
        if($request->filled('code')){
            $query->where('deparment_code', 'like', '%' . $request->code . '%');
        }
        //filter by department status active or inactive

        if($request->status === 'active'){
            $query->where('status', true);
        }
        if($request->status === 'inactive'){
            $query->where('status', false);
        }

        //filter by department creator

        if($request->filled('created_by')){
            $query->whereHas('creator', function ($q) use ($request){
                $q->where('name', 'like', '%' . $request->created_by . '%');
            });
        }

         //filter by department updator

        if($request->filled('updated_by')){
            $query->whereHas('updator', function ($q) use ($request){
                $q->where('name', 'like', '%' . $request->updated_by . '%');
            });
        }

        $departments = $query->get()->map(function ($details){
                        return [
                            'Department ID' => $details->department_id,
                            'Deparment'  => $details->department_name,
                            'Department Code' => $details->department_code,
                            'Description'   => $details->description ?:  'NA',
                            'Status'   => $details->status ? 'Active' : 'Inactive',
                            'Created By' => $details->creator->name,
                            'Updated By'  => $details->updator ? $details->updator->name : 'NA'
                        ];
        });


        if($departments->isEmpty()){
            return response()->json([
                'status' => 'success',
                'message' => 'No department record found'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'  => $departments->count(),
            'data'   => $departments  
        ], 200);
    }
}
