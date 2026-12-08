<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Designation extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['title', 'level', 'min_salary', 'max_salary', 'description'];

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
