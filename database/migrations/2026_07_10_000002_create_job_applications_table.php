<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->binary('uuid', 16)->unique();
            $table->unsignedBigInteger('job_id');
            $table->unsignedBigInteger('candidate_id');
            $table->string('resume_path')->nullable();
            $table->text('cover_letter')->nullable();
            $table->unsignedTinyInteger('status')->default(1)
                  ->comment('1:Applied, 2:Reviewing, 3:Accepted, 4:Rejected, 5:Withdrawn');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('job_id')
                  ->references('id')
                  ->on('jobs')
                  ->onDelete('cascade');

            $table->foreign('candidate_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Prevent duplicate application per job/candidate
            $table->unique(['job_id', 'candidate_id'], 'uq_job_candidate');

            $table->index(['status', 'created_at'], 'idx_applications_status_created');
            $table->index(['candidate_id', 'status'], 'idx_applications_candidate_status');
            $table->index(['job_id', 'status'], 'idx_applications_job_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
