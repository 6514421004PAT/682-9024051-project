<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  public function up()
{
    Schema::create('bubbletea_orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_number');
        $table->decimal('total_price', 10, 2);
        $table->string('payment_method')->default('เงินสด');
        $table->string('status')->default('success');
        $table->string('staff_name')->nullable();
        $table->timestamp('created_at')->useCurrent();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bubbletea_orders');
    }
};
