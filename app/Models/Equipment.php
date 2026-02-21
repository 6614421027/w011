<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    // 1. ระบุชื่อตารางให้ตรงกับใน Migration (ที่มี s)
    protected $table = 'equipments';

    // 2. อนุญาตให้บันทึกข้อมูลแบบ Mass Assignment
    protected $guarded = [];

    // ความสัมพันธ์กลับไปหา Project
    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}