
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->foreignId('hotel_id')
                ->after('id')
                ->constrained('hotels')
                ->cascadeOnDelete();

            $table->string('room_name', 100);
            $table->string('room_type', 50);
            $table->integer('capacity');
            $table->decimal('price', 12, 2);
            $table->integer('total_rooms');
            $table->text('description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('rooms', function (Blueprint $table) {
            $table->dropForeign(['hotel_id']);

            $table->dropColumn([
                'hotel_id',
                'room_name',
                'room_type',
                'capacity',
                'price',
                'total_rooms',
                'description',
            ]);
        });
    }
};
