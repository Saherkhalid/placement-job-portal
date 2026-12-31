<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('job_type')->default('full_time');
            $table->string('location_city');
            $table->unsignedInteger('salary_min')->nullable();
            $table->unsignedInteger('salary_max')->nullable();
            $table->string('status')->default('active');
            $table->timestamp('deadline_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'job_type', 'location_city'], 'idx_opp_filter');
        });
    }
    public function down(): void {
        Schema::dropIfExists('opportunities');
    }
};
