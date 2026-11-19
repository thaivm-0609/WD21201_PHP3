<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Major extends Model
{
    /**
     * khai báo relationship (mối quan hệ với các model khác)
     * Cú pháp: 
     * public function tenMoiQuanHe() 
     * {
     *      return $this->moiQuanHe(TenModel::class, 'khóa ngoại', 'khóa chính');
     * }
     */
    public function subjects(): HasMany
    {
        /** nếu khóa ngoại đặt tên đúng chuẩn tenbang_id
         * thì Laravel có thể tự hiểu, không cần khai báo
         * khóa ngoại nữa, chỉ cần khai báo Model::class
         * 
         * Tên bảng: majors và subjects, tên cột khóa ngoại là major_id
         * thì chỉ cần khai báo Subject::class
         */
        //return $this->hasMany(Subject::class, 'major_id');
        return $this->hasMany(Subject::class);
    }
}
