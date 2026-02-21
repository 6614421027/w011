<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // เพิ่มตัวนี้

class Project extends Model
{
    use HasFactory;

    protected $guarded = [];

    /**
     * ความสัมพันธ์: Project นี้เป็นของ User คนไหน
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * ความสัมพันธ์: Project นี้มีอุปกรณ์อะไรบ้าง (เผื่อใช้ในหน้า Show)
     */
    public function equipments()
    {
        return $this->hasMany(Equipment::class);
    }
    
}