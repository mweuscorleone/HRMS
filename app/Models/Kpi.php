<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kpi extends Model
{
    protected $fillable = [
        'name', 'description', 'weight', 'status'
    ];

    public function employeeKpi(){
        return $this->hasMany(EmployeeKpi::class, 'kpi_id');
    }
}
