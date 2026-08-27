<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'application_number',
        'date_of_birth',
        'gender',
        'phone',
        'address',
        'city',
        'state',
        'pincode',
        'parent_name',
        'parent_phone',
        'tenth_percentage',
        'twelfth_percentage',
        'course_id',
        'status',
        'submitted_at',
        'rejected_reason',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'submitted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}