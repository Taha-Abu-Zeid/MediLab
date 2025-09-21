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
    Schema::create('testimonials', function (Blueprint $table) {
        $table->id();
        $table->string('name');            // الاسم
        $table->string('position')->nullable(); // الوظيفة/الصفة
        $table->string('image')->nullable();    // صورة الشخص
        $table->text('message');           // الرسالة
        $table->tinyInteger('rating')->default(5); // عدد النجوم (افتراضي 5)
        $table->boolean('active')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
