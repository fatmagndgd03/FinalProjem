<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_title')->nullable()->after('order_number');
            $table->string('shipping_city')->nullable()->after('shipping_title');
            $table->text('shipping_address')->nullable()->after('shipping_city');
            $table->string('payment_method')->default('Kapıda Ödeme')->after('shipping_address');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('cicek_id')->nullable()->constrained('cicekler')->nullOnDelete();
            $table->string('product_name');
            $table->decimal('price', 10, 2);
            $table->integer('quantity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['shipping_title', 'shipping_city', 'shipping_address', 'payment_method']);
        });
    }
};
