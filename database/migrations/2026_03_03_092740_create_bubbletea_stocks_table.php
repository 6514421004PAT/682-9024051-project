<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('bubbletea_stocks', function (Blueprint $table) {
        $table->id(); 
        $table->string('product_id')->unique();
        $table->string('product_name');
        $table->integer('quantity');
        $table->integer('min_threshold')->default(10); 
        $table->string('unit');
        $table->decimal('unit_cost', 10, 2)->default(0.00);
        $table->date('receive_date');
        $table->timestamps(); 
    });
}
    public function down(): void
    {
        Schema::dropIfExists('bubbletea_stocks');
    }
}; 