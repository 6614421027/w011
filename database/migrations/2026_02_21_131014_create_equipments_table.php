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
    Schema::create('equipments', function (Blueprint $table) {
        $table->id();
        $table->string('name');              // 9. ชื่ออุปกรณ์
        $table->integer('amount');           // 10. จำนวน
        $table->decimal('unit_price', 10, 2); // 11. ราคาต่อหน่วย
        $table->string('store_name');        // 12. ร้านที่ซื้อ
        $table->date('purchase_date');       // 13. วันที่ซื้อ
        $table->string('receipt_no')->nullable(); // 14. เลขที่ใบเสร็จ
        $table->foreignId('project_id')->constrained()->onDelete('cascade'); // 15. เชื่อมโครงงาน
        $table->timestamps();                // 16, 17.
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipments');
    }
};
