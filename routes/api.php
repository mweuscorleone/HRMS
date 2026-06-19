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
});
