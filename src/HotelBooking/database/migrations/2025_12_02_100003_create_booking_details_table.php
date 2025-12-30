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
        Schema::create('booking_details', function (Blueprint $table) {
            $table->id('BDID');
            $table->unsignedBigInteger('BookingID');
            $table->unsignedBigInteger('RoomID');
            $table->integer('CustomerNumber');
            $table->date('CheckinDate');
            $table->date('CheckoutDate');
            $table->decimal('UnitPrice', 10, 2);
            $table->timestamps();
            
            $table->foreign('BookingID')->references('BookingID')->on('bookings')->onDelete('cascade');
            $table->foreign('RoomID')->references('RoomID')->on('rooms')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('booking_details');
    }
};