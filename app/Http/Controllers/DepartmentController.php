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
    //assign  head of department
    public function assignHod(Request $request, $id){
        $department = Department::where('department_id', $id)->first();

        if(!$department){
            return response()->json([
                'status' => 'failed',
                'message' => 'Department not found please try again'
            ], 404);
        }
        $request->validate([
            'hod'    => 'required|integer|exists:employees,employee_id'
        ],
        [
            'hod.exists'  => 'Provided ID is not an employee'
        ]);

        Department::where('department_id',$department->department_id)->update([
            'head_of_department'  => $request->hod
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Saved successfully!'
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

        $query = DB::table('departments')->leftJoin('employees', 'departments.head_of_department', '=', 
                            'employees.employee_id')
                            ->leftJoin('users as creators', 'departments.created_by', '=', 'creators.id')
                            ->leftJoin('users as updators', 'departments.updated_by', '=', 'updators.id')
                            ->where('departments.deleted_at', NULL)
                            ->select(
                                'departments.department_id as department_id',
                                'departments.department_name as department_name',
                                'departments.department_code as department_code',
                                'employees.first_name as first_name',
                                'employees.middle_name as middle_name',
                                'employees.last_name as last_name',
                                'departments.status as status',
                                'departments.description as description',
                                'creators.name as creator',
                                'updators.name as updator'
                            );

        //filter by deparment name

        if($request->filled('name')){
            $query->where('departments.deparment_name', 'like', '%' . $request->name . '%');
        }

        //filter by department code
        if($request->filled('code')){
            $query->where('departments.deparment_code', 'like', '%' . $request->code . '%');
        }
        //filter by department status active or inactive

        if($request->status  === 'active'){
            $query->where('status', true);
        }
        if($request->status === 'inactive'){
            $query->where('status', false);
        }

        //filter by department creator

        if($request->filled('created_by')){
            $query->where('creators.name', 'like', '%' . $request->created_by . '%');
            
        }

         //filter by department updator

        if($request->filled('updated_by')){
            $query->where('updators.name', 'like', '%' . $request->updated_by . '%');
            
        }
        $departments = $query->get()->map(function ($details){
                         $hod = $details->first_name . " " . $details->middle_name . " " . 
                                $details->last_name;
                        return [
                            'Department ID' => $details->department_id,
                            'Deparment'  => $details->department_name,
                            'Department Code' => $details->department_code,
                            'Head of department' => $hod ? : "NA",
                            'Description'   => $details->description ?:  'NA',
                            'Status'   => $details->status ? 'Active' : 'Inactive',
                            'Created By' => $details->creator,
                            'Updated By'  => $details->updator ? : 'NA'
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
