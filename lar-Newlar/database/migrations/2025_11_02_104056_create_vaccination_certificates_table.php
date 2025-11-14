<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccination_certificates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaccination_id')->constrained('vaccinations')->onDelete('cascade');
            $table->string('certificate_number')->unique();
            $table->string('qr_code_path')->nullable();
            $table->string('pdf_path')->nullable();
            $table->timestamp('generated_at');
            $table->boolean('downloaded_by_owner')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccination_certificates');
    }
};