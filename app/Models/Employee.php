<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'employee_id';
    protected $fillable = [
        'user_id', 'employee_code', 'branch_id', 'department_id', 'position_id',
        'manager_id', 'first_name', 'last_name',
        'middle_name', 'phone', 'gender',
        'date_of_birth', 'marital_status', 'nationality',
        'employement_type', 'hire_date', 'probation_end_date',
        'salary', 'status', 'created_by', 'updated_by'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function manager(){
        return $this->belongsTo(Employee::class, 'manager_id', 'employee_id');
    }
    public function subordinate(){
        return $this->hasMany(Employee::class, 'manager_id', 'employee_id');
    }
    public function branch(){
        return $this->belongsTo(Branch::class, 'branch_id', 'branch_id');
    }
    public function hod(){
        return $this->hasMany(Department::class, 'head_of_department', 'employee_id');
    }
    public function department(){
        return $this->belongsTo(Department::class, 'department_id', 'department_id');
    }
    public function position(){
        return $this->belongsTo(Position::class, 'position_id', 'position_id');
    }
    public function creator(){
        return $this->belongsTo(User::class, 'created_by');
    }
    public function updator(){
        return $this->belongsTo(User::class, 'updated_by');
    }
    public function document(){
        return $this->hasMany(EmployeeDocument::class, 'employee_id');
    }
    public function contact(){
        return $this->hasMany(EmployeeContact::class, 'employee_id');
    }
    public function bank(){
        return $this->hasMany(EmployeeBankAccount::class, 'employee_id');
    }
    public function shift(){
        return $this->hasMany(EmployeeShift::class, 'employee_id');
    }
    public function attendance(){
        return $this->hasMany(Attendance::class, 'employee_id');
    }
    public function leaveRequest(){
        return $this->hasMany(LeaveRequest::class, 'employee_id');
    }
    public function leaveBalance(){
        return $this->hasMany(LeaveBalance::class, 'employee_id');
    }
    public function payroll(){
        return $this->hasMany(Payroll::class, 'employee_id');
    }
    public function interview(){
        return $this->hasMany(Interview::class, 'interviewer_id');
    }
    public function training(){
        return $this->hasMany(EmployeeTraining::class, 'employee_id', 'employee_id');
    }
    public function kpi(){
        return $this->hasMany(EmployeeKpi::class, 'employee_id');
    }
    public function perfomance(){
        return $this->hasMany(PerformanceReview::class,'employee_id');
    }
    public function reviewer(){
        return $this->hasMany(PerformanceReview::class, 'reviewer_id');
    }
    public function asset(){
        return $this->hasMany(EmployeeAsset::class, 'employee_id');
    }

}
