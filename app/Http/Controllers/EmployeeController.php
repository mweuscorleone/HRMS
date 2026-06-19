<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;
use Carbon\Carbon;

class EmployeeController extends Controller
{
    //create new employee
    public function store(Request $request){ 
        $request->validate([
            'user_id'  => 'required|integer|exists:users,id|unique:employees,user_id',
            'branch_id'  => 'required|integer|exists:branches,branch_id',
            'department_id' => 'required|integer|exists:departments,department_id',
            'position_id'  => 'required|integer|exists:positions,position_id',
            'manager_id'   => 'nullable|integer|exists:employees,employee_id',
            'first_name'  => 'required|string|max:255',
            'middle_name'  => 'nullable|string|max:255',
            'last_name'   => 'nullable|string|max:255',
            'gender'      => 'required|string|in:male,female',
            'date_of_birth' => 'required|date|before:today',
            'marital_status'  => 'required|string|in:single,married,divorce',
            'nationality'   => 'nullable|string',
            'employment_type'   => 'required|string|in:contract,permanent,other,volunteer',
            'hire_date'   => 'required|date|before_or_equal:today',
            'probation_end_date' => 'nullable|date|after:today'
            


        ],
        [   'user_id.unique'  => 'User has already have an account with an Employee ID ' .
                             DB::table('employees')->where('user_id', $request->user_id)->value('employee_id'),
            'user_id.exists'  => 'user is not exist please try again',
            'branch_id.exists'  => 'branch is not exist please try again',
            'department_id.exists'  => 'department is not exist please try again',
            'position_id.exists'  => 'position is not exist please try again',
            'manager_id.exists'  => 'manager is not exist please try again',
            'date_of_birth.before'  => 'Your birth of date must be before today',
            'marital_status.in'   => 'marital status must be single, married or divorce',
            'employment_type.in'  => 'employee type must be contract, permanent, other or volunteer',
            'hire_date.before_or_equal' => 'hire date must be today or a day before today',
            'probation_end_date.after'  => 'probation date must be after today'
        ]);
        try{
                DB::beginTransaction();
                $userID = $request->user()->id;

                $salary = Position::where('position_id', $request->position_id)->value('basic_salary');

                $latestEmployee = Employee::latest('employee_id')->value('employee_id');
                $nextEmployee = $latestEmployee ? $latestEmployee + 1 : 1;
                $code  = 'EMP' . str_pad($nextEmployee, 2, '0', STR_PAD_LEFT);


                $employee = Employee::create([
                            'user_id'  => $request->user_id,
                            'employee_code'  => $code,
                            'branch_id'  => $request->branch_id,
                            'department_id' => $request->department_id,
                            'position_id'   => $request->position_id,
                            'manager_id'  => $request->manager_id ?? null,
                            'first_name'  => $request->first_name,
                            'middle_name'  => $request->middle_name ?? null,
                            'last_name'    => $request->last_name ?? null,
                            'gender'      => $request->gender,
                            'date_of_birth'  => $request->date_of_birth ?? null,
                            'marital_status'  => $request->marital_status ?? null,
                            'nationality'   => $request->nationality ?? 'Tanzania',
                            'employment_type'  => $request->employment_type,
                            'hire_date'     => $request->hire_date,
                            'probation_date'  => $request->probation_date ?? null,
                            'salary'    => $salary,
                            'status'   => $request->status ?? true,
                            'created_by'  => $userID

                ]);

                DB::commit();

                return response()->json([
                    'status'  => 'success',
                    'message' => 'Employee created successfully!',
                    'employee'  => $employee
                ], 201);
            }

            catch (Exception $e){
                DB::rollBack();

                Log::error('employee-register-error' . $e->getMessage());
                
                return response()->json([
                    'status'  => 'internal server error',
                    'message'  => 'something went wrong',
                    'error'     => ['message' => $e->getMessage(),
                                    'line'    => $e->getLine(),
                                    'file'    => $e->getFile()]
                ], 500);

            }
    }

    //update an existing employee 
    public function update(Request $request, $id){
        $employee = Employee::where('employee_id', $id)->first();
        $userID = $request->user()->id;

        if(!$employee){
            return response()->json([
                'status'  => 'failed',
                'message' => 'employee is not found please try again later'
            ], 404);
        }

        $request->validate([
             'user_id'  => 'sometimes|integer|exists:users,id',
            'branch_id'  => 'sometimes|integer|exists:branches,branch_id',
            'department_id' => 'sometimes|integer|exists:departments,department_id',
            'position_id'  => 'sometimes|integer|exists:positions,position_id',
            'manager_id'   => 'sometimes|integer|exists:employees,employee_id',
            'first_name'  => 'sometimes|string|max:255',
            'middle_name'  => 'sometimes|string|max:255',
            'last_name'   => 'sometimes|string|max:255',
            'gender'      => 'sometimes|string|in:male,female',
            'date_of_birth' => 'sometimes|date|before:today',
            'marital_status'  => 'sometimes|string|in:single,married,divorce',
            'nationality'   => 'sometimes|string',
            'employment_type'   => 'sometimes|string|in:contract,permanent,other,volunteer',
            'hire_date'   => 'sometimes|date|before_or_equal:today',
            'probation_end_date' => 'sometimes|date|after:today',
            'salary'   => 'sometimes|numeric'
        ]);
        $employee->update([
            'updated_by'  => $userID
        ]);

        $employee->update($request->all());

        return response()->json([
                    'status'  => 'success',
                    'message'  => 'Employee updated successfully!',
                    'error'     => array_keys($request->all())
                ], 200);


        
    }

    //change employee status
    public function changeStatus(Request $request, $id){
        $employee = Employee::where('employee_id', $id)->first();
        $userID = $request->user()->id;

        if(!$employee){
            return response()->json([
                'status'  => 'failed',
                'message' => 'employee is not found please try again later'
            ], 404);
        }

        if($employee->status){
            Employee::where('employee_id', $employee->employee_id)->update([
                'status' => false,
                'updated_by' => $userID
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'employee deactivated successfully!'
            ], 200);
            }
        Employee::where('employee_id', $employee->employee_id)->update([
                'status' => true,
                'updated_by' => $userID
            ]);

            return response()->json([
                'status'  => 'success',
                'message' => 'employee activated successfully!'
            ], 200);

    }

    //deleting employee
    public function destroy($id){
        $employee = Employee::where('employee_id', $id)->first();

        if(!$employee){
            return response()->json([
                'status'  => 'failed',
                'message' => 'employee is not found please try again later'
            ], 404);
        }
        $employee->delete();

        return response()->json([
                'status'  => 'success',
                'message' => 'employee deleted successfully!'
            ], 200);


    }
    //Assigning Manager to employee

    public function assignManager(Request $request,$id){
        $employee = Employee::where('employee_id', $id)->first();
        $userID = $request->user()->id;

        if(!$employee){
            return response()->json([
                'status'  => 'failed',
                'message' => 'employee is not found please try again later'
            ], 404);
        }
        $request->validate([
            'manager_id'  => 'required|integer|exists:employees,employee_id'
        ],
        [
            'manager_id.exists' => 'Manager is not exist on employee list'
        ]);

        if(!is_null($employee->manager_id)){
            return response()->json([
                'status'  => 'failed',
                'message' => 'employee has already assigned'
            ], 400);
        }

        $employee->update([
            'manager_id'  => $request->manager_id,
            'updated_by' => $userID
        ]);

        return response()->json([
                'status'  => 'success',
                'message' => 'employee assigned to a manager succcessfullly!'
            ], 200);

    }


    //get all employee list

    public function index(Request $request){

        $request->validate([
            'department_name' => ['nullable','string'],
            'position_title'  => ['nullable','string'],
            'manager_name'   => ['nullable','string'],
            'employee_name'  => ['nullable', 'string'],
            'marital_status'  => ['nullable', 'string', 'in:single,married,divorce'],
            'employment_type'   => ['nullable', 'string', 'in:contract,permanent,other,volunteer'],
            'employee_status' => ['nullable', 'string', 'in:active,inactive'],
            'created_by'     => ['nullable', 'string'],
            'updated_by'     => ['nullable', 'string'],
            
        ]);

        $query = DB::table('employees')->join('positions', 'employees.position_id', '=', 'positions.position_id')
                    ->join('departments', 'employees.department_id', '=', 'departments.department_id')
                    ->leftJoin('employees as manager', 'employees.manager_id', '=', 'manager.employee_id')
                    ->leftJoin('users', 'employees.user_id', '=', 'users.id')
                    ->leftJoin('users as creators', 'employees.created_by', '=', 'creators.id')
                    ->leftJoin('users as updator' , 'employees.updated_by', '=', 'updator.id')
                    ->where('employees.deleted_at', NULL)
                    ->select(
                        'employees.employee_id as employee_id',
                        'employees.first_name as first_name',
                        'employees.middle_name as middle_name',
                        'employees.last_name as last_name',
                        'manager.first_name as manager_first_name',
                        'manager.middle_name as manager_middle_name',
                        'manager.last_name as manager_last_name',
                        'departments.department_name as department_name',
                        'employees.employee_code as employee_code',
                        'employees.marital_status as employee_marital_status',
                        'employees.date_of_birth as date_of_birth',
                        'employees.employment_type as employment_type',
                        'employees.salary as salary',
                        'employees.nationality as nationality',
                        'positions.title as title',
                        'employees.gender as gender',
                        'creators.name as creator_name',
                        'updator.name as updator_name',
                        'employees.hire_date as hire_date',
                        'employees.probation_end_date as probation_end_date',
                        'employees.status as employee_status',
                        'employees.created_at as created_at',
                        'employees.updated_at as updated_at'
                    );
        

         //filter by employee name
        if($request->filled('employee_name')){
            $query->where('employees.first_name', 'like', '%' . $request->employee_name. '%');
            
        }
        //filter by department name
        if($request->filled('department_name')){
            $query->where('departments.department_name', 'like', '%' . $request->department_name. '%');
            
        }

        //filter by position title
        if($request->filled('position_title')){
            $query->where('positions.title', 'like', '%' . $request->position_title. '%');
            
        }

        //filter by manager name
        if($request->filled('manager_name')){
            $query->where('manager.first_name', 'like', '%' . $request->manager_name. '%');
        
        }
        
        //filteer by employee status
        if($request->employee_status === 'active'){
            $query->where('employees.status', true);
        }
         if($request->employee_status === 'inactive'){
            $query->where('employees.status', false);
        }

        //filter by marital_status
        if($request->filled('marital_status')){
            $query->where('employees.marital_status', $request->marital_status);
        }
        

        //filter by employment type
        if($request->employment_type === 'contract'){
            $query->where('employees.employment_type', $request->employment_type);
        }
        if($request->employment_type === 'permanent'){
            $query->where('employees.employment_type', $request->employment_type);
        }
        if($request->employment_type === 'volunteer'){
            $query->where('employees.employment_type', $request->employment_type);
        }
        if($request->employment_type === 'other'){
            $query->where('employees.employment_type', $request->employment_type);
        }

        //filter by creator
        if($request->filled('created_by')){
            $query->where('creators.name', 'like', '%' . $request->created_by . '%');
        
        }
        //filter by updator
        if($request->filled('updated_by')){
            $query->where('updator.name', 'like', '%' . $request->updated_by . '%');
            
        }

        $employees = $query->get()->map(function ($employee){
                        $fullName = $employee->first_name . " " . $employee->middle_name . " "
                                    . $employee->last_name;
                        $managerFullName = $employee->manager_first_name. " " . $employee->manager_middle_name . " "
                                    . $employee->manager_last_name;
                        return [
                            'Employee ID' => $employee->employee_id,
                            'Employee Name'  => $fullName,
                            'Gender'    => $employee->gender,
                            'Position'       => $employee->title,
                            'Employee code'   => $employee->employee_code,
                            'Nationality'     => $employee->nationality,
                            'Department'      => $employee->department_name,
                            'Manager'       => is_null($managerFullName)? "NA": $managerFullName,
                            'Employment type'   => $employee->employment_type,
                            'Hire date'      => $employee->hire_date,
                            'Marital Status'   => $employee->employee_marital_status,
                            'Age'           => Carbon::parse($employee->date_of_birth)->age,
                            'Salary'         => $employee->salary,
                            'Probation End Date'  => $employee->probation_end_date ? :  'NA',
                            'Status'   => $employee->employee_status ? "Active" : "Inactive",
                            'Created By'   => $employee->creator_name,
                            'Created at'   => Carbon::parse($employee->created_at)->format('Y-m-d H:i:s'),
                            'Updated By'    => $employee->updator_name ? : 'NA',
                            'Updated at'   => Carbon::parse($employee->updated_at)->format('Y-m-d H:i:s')? : 'NA'
                            

                            
                        ];
        });
        

        if($employees->isEmpty()){
            return response()->json([
                'status'  => 'success',
                'message'  => 'NO employee data found'
            ], 200);
        }

        return response()->json([
            'status'  => 'success',
            'count'   => $employees->count(),
            'data'    => $employees
        ], 200);
        


        

    }


    
}
