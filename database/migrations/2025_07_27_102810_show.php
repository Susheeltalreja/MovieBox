<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('shows')) {
            Schema::create('shows', function (Blueprint $table) {
                $table->id('Show_Id');
                $table->unsignedBigInteger('movie_id')->nullable();
                $table->string('Show_Movie');
                $table->integer('Box_Price');
                $table->integer('Platinum_Price');
                $table->integer('Gold_Price');
                $table->string('Show_City');
                $table->string('Show_location');
                $table->date('Show_Date');
                $table->time('Show_Time');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shows');
    }
};
