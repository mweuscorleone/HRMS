<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\LeaveTypeController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeBankAccountController;
use App\Http\Controllers\EmployeeContactController;
use App\Http\Controllers\JobPositionController;
use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\EmployeeTrainingController;
use App\Http\Controllers\KpiController;
use App\Http\Controllers\EmployeeKpiController;
use App\Http\Controllers\PayrollPeriodController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//THESE ROUTE CAN BE ACCESSED BY ANY USER 

Route::post('user/login', [AuthController::class, 'login']); //user login  endpoint
Route::post('generate/reset-password/token', [AuthController::class, 'requestToken']);// endpoint for reset password token generation
Route::post('reset/password', [AuthController::class, 'passwordReset']);// endpoint for reset password


//THESE ROUTES ONLY ADMIN CAN ACCESS

Route::middleware(['auth:api', 'role:admin'])->group(function (){
    //USER MANAGEMENT
    Route::post('create/user', [UserController::class, 'store']);
    Route::put('update/user/{id}', [UserController::class, 'update']);
    Route::delete('delete/user/{id}', [UserController::class, 'destroy']);
    Route::get('users/list', [UserController::class, 'index']);//USER MANAGEMENT
    Route::post('create/user', [UserController::class, 'store']);
    Route::put('update/user/{id}', [UserController::class, 'update']);
    Route::delete('delete/user/{id}', [UserController::class, 'destroy']);
    Route::get('users/list', [UserController::class, 'index']);


       //ROLE MANAGEMENT
    Route::post('create/role', [RoleController::class, 'store']);
    Route::put('update/role/{id}', [RoleController::class, 'update']);
    Route::delete('delete/role/{id}', [RoleController::class, 'destroy']);
    Route::get('roles/list', [RoleController::class, 'index']);
    Route::patch('change/role-status/{id}', [RoleController::class, 'changeStatus']);


       //LEAVE TYPES MANAGEMENT
    Route::post('create/leave-type', [LeaveTypeController::class, 'store']);
    Route::put('update/leave-type/{id}', [LeaveTypeController::class, 'update']);
    Route::delete('delete/leave-type/{id}', [LeaveTypeController::class, 'destroy']);
    Route::get('leave-types/list', [LeaveTypeController::class, 'index']);
    Route::patch('change/leave-type-status/{id}', [LeaveTypeController::class, 'changeStatus']);

       //BRACH MANAGEMENT
    Route::post('create/branch', [BranchController::class, 'store']);
    Route::put('update/branch/{id}', [BranchController::class, 'update']);
    Route::delete('delete/branch/{id}', [BranchController::class, 'destroy']);
    Route::get('branches/list', [BranchController::class, 'index']);
    Route::patch('change/branch-status/{id}', [BranchController::class, 'changeStatus']);

     //DEPARTMENT MANAGEMENT
    Route::post('create/department', [DepartmentController::class, 'store']);
    Route::put('update/department/{id}', [DepartmentController::class, 'update']);
    Route::delete('delete/department/{id}', [DepartmentController::class, 'destroy']);
    Route::get('departments/list', [DepartmentController::class, 'index']);
    Route::patch('change/department-status/{id}', [DepartmentController::class, 'changeStatus']);
    Route::patch('assign-hod/{id}', [DepartmentController::class, 'assignHod']);

    //POSITION MANAGEMENT
    Route::post('create/position', [PositionController::class, 'store']);
    Route::put('update/position/{id}', [PositionController::class, 'update']);
    Route::delete('delete/position/{id}', [PositionController::class, 'destroy']);
    Route::get('positions/list', [PositionController::class, 'index']);
    Route::patch('change/position-status/{id}', [PositionController::class, 'changeStatus']);

     //EMPLOYEE MANAGEMENT
    Route::post('create/employee', [EmployeeController::class, 'store']);
    Route::put('update/employee/{id}', [EmployeeController::class, 'update']);
    Route::delete('delete/employee/{id}', [EmployeeController::class, 'destroy']);
    Route::get('employees/list', [EmployeeController::class, 'index']);
    Route::patch('assign-manager/{id}', [EmployeeController::class, 'assignManager']);
    Route::patch('change/employee-status/{id}', [EmployeeController::class, 'changeStatus']);

    //EMPLOYEE BANK ACCOUNTS MANAGEMENT
    Route::post('create/bank-account', [EmployeeBankAccountController::class, 'store']);
    Route::put('update/bank-account/{id}', [EmployeeBankAccountController::class, 'update']);
    Route::delete('delete/bank-account/{id}', [EmployeeBankAccountController::class, 'destroy']);
    Route::get('bank-accounts/list', [EmployeeBankAccountController::class, 'index']);

     //EMPLOYEE CONTACTS MANAGEMENT
    Route::post('create/employee-contact', [EmployeeContactController::class, 'store']);
    Route::put('update/employee-contact/{id}', [EmployeeContactController::class, 'update']);
    Route::delete('delete/employee-contact/{id}', [EmployeeContactController::class, 'destroy']);
    Route::get('employee-contacts/list', [EmployeeContactController::class, 'index']);

    //JOB POSITION MANAGEMENT
    Route::post('create/job-position', [JobPositionController::class, 'store']);
    Route::put('update/job-position/{id}', [JobPositionController::class, 'update']);
    Route::delete('delete/job-position/{id}', [JobPositionController::class, 'destroy']);
    Route::get('job-positions/list', [JobPositionController::class, 'index']);

    //JOB APPLICATION MANAGEMENT
    Route::post('create/job-application', [ApplicantController::class, 'store']);
    Route::put('update/job-application/{id}', [ApplicantController::class, 'update']);
    Route::delete('delete/job-application/{id}', [ApplicantController::class, 'destroy']);
    Route::get('job-applications/list', [ApplicantController::class, 'index']);

     //TRAINING MANAGEMENT
    Route::post('create/training', [TrainingController::class, 'store']);
    Route::put('update/training/{id}', [TrainingController::class, 'update']);
    Route::delete('delete/training/{id}', [TrainingController::class, 'destroy']);
    Route::get('trainings/list', [TrainingController::class, 'index']);

    //EMPLOYEE TRAINING MANAGEMENT
    Route::post('create/employee-training', [EmployeeTrainingController::class, 'store']);
    Route::put('update/employee-training/{id}', [EmployeeTrainingController::class, 'update']);
    Route::delete('delete/employee-training/{id}', [EmployeeTrainingController::class, 'destroy']);
    Route::get('employee-trainings/list', [EmployeeTrainingController::class, 'index']);

     //KPIS MANAGEMENT
    Route::post('create/kpi', [KpiController::class, 'store']);
    Route::put('update/kpi/{id}', [KpiController::class, 'update']);
    Route::delete('delete/kpi/{id}', [KpiController::class, 'destroy']);
    Route::get('kpis/list', [KpiController::class, 'index']);

    //EMPLOYEE KPIS MANAGEMENT
    Route::post('create/employee-kpi', [EmployeeKpiController::class, 'store']);
    Route::delete('delete/employee-kpi/{id}', [EmployeeKpiController::class, 'destroy']);
    Route::get('employee-kpis/list', [EmployeeKpiController::class, 'index']);

     //PAYROLL PERIOD MANAGEMENT
    Route::post('create/payroll-period', [PayrollPeriodController::class, 'store']);
    Route::put('update/payroll-period/{id}', [PayrollPeriodController::class, 'update']);
    Route::delete('delete/payroll-period/{id}', [PayrollPeriodController::class, 'destroy']);
    Route::get('payroll-periods/list', [PayrollPeriodController::class, 'index']);
});
