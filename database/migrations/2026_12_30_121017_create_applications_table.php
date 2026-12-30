<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
            $table->foreignId('candidate_profile_id')->constrained()->cascadeOnDelete();
            $table->string('current_status')->default('submitted');
            $table->text('cover_note')->nullable();
            $table->timestamp('applied_at')->useCurrent();
            $table->timestamps();
            $table->unique(['opportunity_id', 'candidate_profile_id'], 'uq_opportunity_candidate');
            $table->index(['opportunity_id', 'current_status'], 'idx_app_pipeline');
        });
    }
    public function down(): void {
        Schema::dropIfExists('applications');
    }
};
