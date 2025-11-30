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
        Schema::table('lieuvotes', function (Blueprint $table) {
            $table->integer('nbrelecteurs');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('lieuvotes', function (Blueprint $table) {
             $table->dropColumn('nbrelecteurs');
        });
    }
};
