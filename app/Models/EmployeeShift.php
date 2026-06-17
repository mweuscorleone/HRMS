<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeShift extends Model
{
    protected $fillable = ['employee_id', 'shift_id', 'effective_date'];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');

    }
    public function shift(){
        return $this->belongsTo(Shift::class, 'shift_id');
    }
}
