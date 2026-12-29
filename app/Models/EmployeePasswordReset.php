<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EmployeePasswordReset extends Model
{
    public $incrementing = false;
    public $timestamps = false;
    protected $primaryKey = 'emp_id';
    protected $keyType = 'string';
    protected $guarded = [];
    protected $casts = ['created_at' => 'datetime'];
}
