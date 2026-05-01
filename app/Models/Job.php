<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{   
    protected $fillable = [
        'user_id',
        'title',
        'company',
        'location',
        'location_url',
        'image',
        'description',
        'requirements',
        'responsibilities',
        'salary_range',
        'job_type',
        'skills',
        'deadline',
        'is_active',
    ];
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();

            // 👤 recruiter
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // 🧾 basic info
            $table->string('title');
            $table->string('company');
            $table->string('location')->nullable();
            $table->string('location_url')->nullable(); // 🔥 Google Maps link

            // 🖼️ media
            $table->string('image')->nullable(); // job banner / company image

            // 📄 job details
            $table->text('description')->nullable();
            $table->text('requirements')->nullable();
            $table->text('responsibilities')->nullable();

            // 💰 salary + type
            $table->string('salary_range')->nullable();
            $table->enum('job_type', ['full-time', 'part-time', 'remote', 'internship'])->default('full-time');

            // 🎯 skills
            $table->string('skills')->nullable(); // comma separated

            // 📅 deadline
            $table->date('deadline')->nullable();

            // 🔥 status
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }
}
