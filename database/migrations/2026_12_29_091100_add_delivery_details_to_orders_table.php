<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('recipient_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('delivery_address')->nullable();
            $table->string('city')->nullable();
            $table->text('delivery_note')->nullable();
            $table->string('payment_status')->default('unpaid');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'recipient_name',
                'phone',
                'delivery_address',
                'city',
                'delivery_note',
                'payment_status',
            ]);
        });
    }
};
