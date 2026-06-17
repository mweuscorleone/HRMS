<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

#[Fillable(['name', 'email', 'password', 'role_id', 'expire_date_time'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements JWTSubject
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function getJWTIdentifier(){
        return $this->getKey();
    }
    public function getJWTCustomClaims(){
        return [
            'role' => $this->role,
            'permission' => $this->permission
        ];
    }

    public function role(){
        return $this->belongsTo(Role::class);
    }
    public function create_department(){
        return $this->hasMany(Department::class, 'created_by');
    }
    public function update_department(){
      return $this->hasMany(Department::class, 'updated_by');
    }
    public function employee(){
        return $this->hasMany(Employee::class, 'user_id');

    }
    public function employee_create(){
        return $this->hasMany(Employee::class, 'created_by');
    }
    public function employee_update(){
        return $this->hasMany(Employee::class, 'updated_by');
    }
    public function leaveRequest(){
        return $this->hasMany(LeaveRequest::class, 'approved_by');
    }
    public function payroll(){
        return $this->hasMany(Payroll::class, 'generated_by');
    }
    public function notification(){
        return $this->hasMany(Notification::class);
    }


}
