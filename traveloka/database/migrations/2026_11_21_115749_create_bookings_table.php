
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Identitas pemesanan Traveloka
            $table->string('booking_code')->unique();

            // Identitas sistem hotel tujuan
            $table->string('hotel_source');
            $table->unsignedBigInteger('hotel_booking_id')->nullable();
            $table->string('hotel_booking_code')->nullable();

            // Informasi hotel dan kamar
            $table->unsignedBigInteger('hotel_id');
            $table->unsignedBigInteger('room_id');
            $table->string('hotel_name');
            $table->string('room_name');

            // Data pelanggan
            $table->string('customer_name', 100);
            $table->string('customer_email', 100);
            $table->string('customer_phone', 20);

            // Informasi menginap
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('quantity');
            $table->decimal('total_price', 12, 2);

            // Status pemesanan
            $table->string('status')->default('pending');

            // Respons dari API hotel
            $table->json('hotel_response')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
