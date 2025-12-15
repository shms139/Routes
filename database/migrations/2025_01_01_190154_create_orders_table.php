<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('status');
           //        $table->string('price');//->default(0) //  تحديد قيمة افتراضية 0 للـ price
            $table->foreignId('username_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete()->default(1);  // علاقة مع جدول المستخدمين
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
