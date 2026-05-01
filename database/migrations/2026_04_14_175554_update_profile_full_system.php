<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::table('users', function (Blueprint $table) {

        if (!Schema::hasColumn('users', 'profile_photo')) {
            $table->string('profile_photo')->nullable();
        }

        if (!Schema::hasColumn('users', 'phone')) {
            $table->string('phone')->nullable();
        }

        if (!Schema::hasColumn('users', 'bio')) {
            $table->text('bio')->nullable();
        }

        if (!Schema::hasColumn('users', 'university')) {
            $table->string('university')->nullable();
        }

        if (!Schema::hasColumn('users', 'skills')) {
            $table->string('skills')->nullable();
        }

        if (!Schema::hasColumn('users', 'experience')) {
            $table->text('experience')->nullable();
        }

        if (!Schema::hasColumn('users', 'achievements')) {
            $table->text('achievements')->nullable();
        }

        if (!Schema::hasColumn('users', 'cv')) {
            $table->string('cv')->nullable();
        }

        if (!Schema::hasColumn('users', 'certificate')) {
            $table->string('certificate')->nullable();
        }

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
