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
        if(!Schema::hasTable('contact_us')){
            Schema::create('contact_us', function(Blueprint $table){
                $table->id('Contact_id');
                $table->unsignedBigInteger('user_id');
                $table->string('name');
                $table->string('user_email');
                $table->string('user_subject');
                $table->string('user_message');
                $table->timestamps();
                
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_us');
    }
};
