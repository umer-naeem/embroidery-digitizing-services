<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('design_name')->nullable()->after('phone');
            $table->string('width')->nullable()->after('design_name');
            $table->string('height')->nullable()->after('width');
            $table->string('fabric_type')->nullable()->after('height');
            $table->string('service_type')->nullable()->after('fabric_type');
            $table->string('delivery_time')->nullable()->after('service_type');
            $table->string('tracking_step')->default('order_placed')->after('delivery_time');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'design_name',
                'width',
                'height',
                'fabric_type',
                'service_type',
                'delivery_time',
                'tracking_step',
            ]);
        });
    }
};
