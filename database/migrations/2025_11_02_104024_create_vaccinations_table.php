<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaccinations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dog_id')->constrained('dogs')->onDelete('cascade');
            $table->foreignId('health_worker_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('vaccine_type_id')->constrained('vaccine_types')->onDelete('cascade');
            $table->foreignId('vaccine_batch_id')->constrained('vaccine_batches')->onDelete('cascade');
            $table->date('vaccination_date');
            $table->date('next_due_date');
            $table->string('visit_group_id')->nullable();
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_synced')->default(true);
            $table->timestamp('synced_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaccinations');
    }
};