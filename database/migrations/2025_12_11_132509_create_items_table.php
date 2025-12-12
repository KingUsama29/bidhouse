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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('title'); 
            $table->text('description')->nullable();
            $table->decimal('starting_price', 15, 2);
            $table->decimal('current_price', 15, 2);
            $table->timestamp('start_time');
            $table->timestamp('end_time');
            $table->enum('status', ['open', 'closed'])->default('open');
            $table->unsignedBigInteger('winner_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->timestamps();


            $table->foreign('winner_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->cascadeOnDelet();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
