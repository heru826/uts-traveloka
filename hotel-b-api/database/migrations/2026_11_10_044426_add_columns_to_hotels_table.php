
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->string('name', 100)->after('id');
            $table->string('address')->after('name');
            $table->string('city', 100)->after('address');
            $table->text('description')->nullable()->after('city');
            $table->string('phone', 20)->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn([
                'name',
                'address',
                'city',
                'description',
                'phone',
            ]);
        });
    }
};
