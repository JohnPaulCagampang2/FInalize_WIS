<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccine_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaccine_type_id')->constrained('vaccine_types')->onDelete('cascade');
            $table->string('batch_number')->unique();
            $table->string('manufacturer');
            $table->date('expiry_date');
            $table->integer('quantity_received');
            $table->integer('quantity_remaining');
            $table->string('purok');
            $table->date('received_date');
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccine_batches');
    }
};