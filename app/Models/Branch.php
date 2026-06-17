<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Branch extends Model
{
    use HasFactory, SoftDeletes;

    protected $primaryKey = 'branch_id';

    protected $fillable = [
        'name', 'code', 'country', 'city', 'address', 'phone', 'email', 'status'
    ];
}
