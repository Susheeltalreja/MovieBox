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
        if (!Schema::hasTable('table')) {
            Schema::create('table', function (Blueprint $table) {
                $table->id('Ticket_id');
                $table->integer('Total_Ticket');
                $table->integer('Box_Ticket');
                $table->integer('Platinum_Ticket');
                $table->integer('Gold_Ticket');
                $table->unsignedBigInteger('show_id');
                $table->foreign('show_id')->references('Show_Id')->on('shows');
                $table->timestamps();

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table');
    }
};
