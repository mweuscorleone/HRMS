<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = [
        'employee_id', 'period_id', 'basic_salary', 
        'allowance', 'bonus', 'deduction', 'tax',
        'net_salary', 'generated_by', 'status'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function period(){
        return $this->belongsTo(PayrollPeriod::class, 'period_id');
    }
    public function generator(){
        return $this->belongsTo(User::class, 'generated_by');
    }
    public function item(){
        return $this->hasMany(PayrollItem::class, 'payroll_id');
    }
}
