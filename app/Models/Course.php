<?php

namespace App\Models;

use App\Models\Admission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
    ];

    public function admissions()
    {
        return $this->hasMany(Admission::class);
    }
}