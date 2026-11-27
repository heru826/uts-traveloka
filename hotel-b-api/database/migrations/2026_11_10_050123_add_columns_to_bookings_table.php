
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('room_id')
                ->after('id')
                ->constrained('rooms')
                ->restrictOnDelete();

            $table->string('customer_name', 100);
            $table->string('customer_email', 100);
            $table->string('customer_phone', 20);
            $table->date('check_in');
            $table->date('check_out');
            $table->integer('quantity');
            $table->decimal('total_price', 12, 2);
            $table->string('booking_code', 30)->unique();
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
            ])->default('pending');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['room_id']);

            $table->dropColumn([
                'room_id',
                'customer_name',
                'customer_email',
                'customer_phone',
                'check_in',
                'check_out',
                'quantity',
                'total_price',
                'booking_code',
                'status',
            ]);
        });
    }
};
