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
        if (!Schema::hasTable('booking')) {
            Schema::create('booking', function (Blueprint $table) {
                $table->id('booking_id');
                $table->integer('user_id');
                $table->string('Name');
                $table->string('Email');
                $table->string('Ticket_Type');
                $table->string('Total_Buy');
                $table->unsignedBigInteger('show_id');
                $table->foreign('show_id')->references('Show_Id')->on('shows');
                $table->integer('Paid_Seats')->default(0);
                $table->integer('Kid_Seats')->default(0);
                $table->timestamps();

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
