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
        if(!Schema::hasTable('movie')){
            Schema::create('movie' , function(Blueprint $table){
                $table->id('Movie_id');
                $table->string('Movie_Name');
                $table->string('Movie_Category');
                $table->string('Movie_Language');
                $table->date('Movie_Date');
                $table->string('Movie_Duration');
                $table->string('Movie_Rating');
                $table->longText('Movie_Description');
                $table->string('Movie_Trailer');
                $table->string('Movie_link')->nullable();
                $table->string('Movie_Image');
                $table->timestamps();

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('movie');
    }
};
