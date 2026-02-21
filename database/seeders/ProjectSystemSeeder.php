<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {
    // 1. สร้าง User ตัวอย่างก่อน
    $user = \App\Models\User::updateOrCreate(
        ['email' => 'student@example.com'], // ป้องกันการสร้างซ้ำถ้าเผลอรัน seeder อีกรอบ
        [
            'name' => 'สมชาย ใจดี',
            'password' => bcrypt('password'), // ใส่รหัสผ่านเริ่มต้นไว้
        ]
    );

    // 2. ใช้ ID จาก User ที่สร้างเมื่อกี้มาใส่ใน Project
    $project = \App\Models\Project::create([
        'project_code' => 'PROJ-2026-001',
        'title_th' => 'ระบบ AI ตรวจจับแมลงในสวนทุเรียน',
        'title_en' => 'AI Insect Detection in Durian Orchard',
        'abstract' => 'โครงงานนี้ใช้ Deep Learning ในการวิเคราะห์...',
        'status' => 'approved',
        'user_id' => $user->id, // เปลี่ยนจาก 1 เป็น $user->id เพื่อความชัวร์
    ]);

    // 3. สร้างข้อมูลอุปกรณ์ (ถ้ามี Model Equipment แล้ว)
    if (class_exists('\App\Models\Equipment')) {
        \App\Models\Equipment::create([
            'name' => 'Raspberry Pi 5',
            'amount' => 1,
            'unit_price' => 3200.00,
            'store_name' => 'IT City',
            'purchase_date' => '2026-02-15',
            'project_id' => $project->id
        ]);
    }
}
}
