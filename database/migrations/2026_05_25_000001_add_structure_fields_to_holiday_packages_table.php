<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('holiday_packages', function (Blueprint $table) {
            $table->string('type')->default('domestic')->after('country'); // 'domestic' or 'international'
            $table->string('region')->nullable()->after('type'); // e.g. Kashmir, Maldives
            $table->json('sub_destinations')->nullable()->after('region'); // e.g. ["Srinagar", "Gulmarg"]

            $table->index('type');
            $table->index('region');
        });
    }

    public function down(): void
    {
        Schema::table('holiday_packages', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropIndex(['region']);
            
            $table->dropColumn(['type', 'region', 'sub_destinations']);
        });
    }
};
