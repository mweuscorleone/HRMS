<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        'name', 'asset_code', 'serial_number', 'purchase_date',
        'status'
    ];
    public function employeeAsset(){
        return $this->hasMany(EmployeeAsset::class,'asset_id');
    }
}
