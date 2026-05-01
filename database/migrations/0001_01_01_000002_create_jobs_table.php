<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {

            $table->id();

            // 🔗 recruiter
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // 📄 job info
            $table->string('title');
            $table->string('company');

            $table->string('location')->nullable();
            $table->string('location_url')->nullable();

            $table->text('description');
            $table->text('requirements')->nullable();

            $table->string('salary_range')->nullable();
            $table->string('job_type'); // full-time, part-time etc

            $table->date('deadline')->nullable();

            // 🖼️ image
            $table->string('image')->nullable();

            // 🔥 active status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });

        // ❗ এগুলো রাখতে পারো (optional but OK)
        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->text('connection');
            $table->text('queue');
            $table->longText('payload');
            $table->longText('exception');
            $table->timestamp('failed_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('failed_jobs');
    }
};