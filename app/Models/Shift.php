<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model
{
    protected $fillable = [
        'name', 'start_time', 'end_time', 'break_minutes', 'status'
    ];

    public function employee_shift(){
        return $this->hasMany(EmployeeShift::class, 'shift_id');
    }
}
