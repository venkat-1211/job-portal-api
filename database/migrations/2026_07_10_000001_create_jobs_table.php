<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs_final', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->binary('uuid', 16)->unique();
            $table->unsignedBigInteger('employer_id');
            $table->string('title');
            $table->text('description');
            $table->text('requirements')->nullable();
            $table->string('location');
            $table->string('salary_range')->nullable();
            $table->string('job_type')->default('full-time')->comment('full-time, part-time, contract, remote');
            $table->string('experience_level')->nullable()->comment('junior, mid, senior');
            $table->date('deadline')->nullable();
            $table->unsignedTinyInteger('status')->default(1)->comment('1:Open, 2:Closed, 3:Draft');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('employer_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            $table->index(['status', 'created_at'], 'idx_jobs_status_created');
            $table->index(['employer_id', 'status'], 'idx_jobs_employer_status');
            $table->index('location', 'idx_jobs_location');
            $table->index('job_type', 'idx_jobs_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
