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
    Schema::create('exams', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->integer('total_questions')->default(30);
        $table->integer('duration_minutes')->default(60);
        $table->integer('pass_percentage')->default(70);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exams');
    }
};
