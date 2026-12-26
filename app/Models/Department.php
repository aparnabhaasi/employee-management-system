<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $primaryKey = 'dept_id';

    public $timestamps = false;

    protected $fillable = ['dept_name'];

    public function employees()
    {
        return $this->hasMany(Employee::class, 'dept_id', 'dept_id');
    }
}
