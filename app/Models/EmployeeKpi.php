<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeKpi extends Model
{
    protected $fillable = [
        'employee_id', 'kpi_id', 'period', 'target',
        'actual', 'score'
    ];
    public function employee(){
        return $this->belongsTo(Employee::class, 'employee_id');
    }
    public function kpi(){
        return $this->belongsTo(Kpi::class, 'kpi_id');
    }
}
