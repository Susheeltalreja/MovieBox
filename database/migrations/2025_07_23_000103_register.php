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
        if(!Schema::hasTable('register')){
            Schema::create('register', function(Blueprint $table){
                $table->id('User_Id');
                $table->string('User_Name');
                $table->string('User_Email')->unique();
                $table->string('Role');
                $table->string('User_Password');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('register');
    }
};
