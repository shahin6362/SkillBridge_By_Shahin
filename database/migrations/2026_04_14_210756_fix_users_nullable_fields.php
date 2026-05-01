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

        $table->string('phone')->nullable()->change();
        $table->text('bio')->nullable()->change();
        $table->string('university')->nullable()->change();
        $table->string('skills')->nullable()->change();
        $table->text('experience')->nullable()->change();
        $table->text('achievements')->nullable()->change();
        $table->string('profile_photo')->nullable()->change();
        $table->string('cv')->nullable()->change();
        $table->string('certificate')->nullable()->change();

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
