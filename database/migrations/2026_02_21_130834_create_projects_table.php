<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string('project_code')->unique();   // 1. รหัสโครงงาน
        $table->string('title_th');                 // 2. ชื่อภาษาไทย
        $table->string('title_en');                 // 3. ชื่อภาษาอังกฤษ
        $table->text('abstract');                   // 4. บทคัดย่อ
        $table->enum('status', ['draft', 'approved', 'finished']); // 5. สถานะ
        $table->foreignId('user_id')->constrained(); // 6. รหัสนักศึกษา (FK)
        $table->timestamps();                       // 7, 8. วันที่สร้าง/แก้ไข
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
