<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Subject extends Model
{
    protected $fillable = [
        'name',
        'code',
        'status',
        'major_id',
    ];

    //1 subject thuộc về 1 major
    public function major(): BelongsTo
    {
        return $this->belongsTo(Major::class);
    }

    /** 1 môn học (subjects) có nhiều sinh viên (students) 
     * và 1 sinh viên học nhiều môn. Quan hệ n-n
     * sử dụng ->belongsToMany(TenClass::class, 'ten_bang_trung_gian');
     */
    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'student_subjects');
    }
}
