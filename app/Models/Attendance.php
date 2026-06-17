<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{   protected $primaryKey = 'attendace_id';
    protected $fillable = [
        'employee_id', 'attendance_date',
        'clock_in', 'clock_out', 'worked_hours',
        'overtime_hours', 'late_minutes', 'status'
    ];

    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
