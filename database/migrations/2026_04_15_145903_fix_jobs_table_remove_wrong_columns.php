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
    Schema::table('jobs', function (Blueprint $table) {

        if (Schema::hasColumn('jobs', 'payload')) {
            $table->dropColumn('payload');
        }

        if (Schema::hasColumn('jobs', 'queue')) {
            $table->dropColumn('queue');
        }

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::table('jobs', function (Blueprint $table) {
        $table->text('payload')->nullable();
        $table->string('queue')->nullable();
    });
    }
};
