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
        Schema::create('rooms', function (Blueprint $table) {
            $table->id('RoomID');
            $table->char('RoomCode', 10)->unique(); // PH + 8 digits = 10 chars
            $table->integer('FloorNum');
            $table->decimal('CurrentPrice', 10, 2);
            $table->integer('MaxCapacity');
            $table->enum('RoomStatus', ['Sẵn sàng', 'Đã cho thuê', 'Bảo trì'])->default('Sẵn sàng');
            $table->unsignedBigInteger('RoomTypeID');
            $table->timestamps();
            
            $table->foreign('RoomTypeID')->references('RoomTypeID')->on('room_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};