<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::create('bubbletea_menus', function (Blueprint $table) {
        $table->id();                                     
        $table->string('menu_name');                      
        $table->string('category');                       
        $table->decimal('price', 8, 2);                   
        $table->string('size')->default('M');             
        $table->boolean('is_available')->default(true);   
        $table->string('image_path')->nullable();     
        $table->timestamps(); 
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bubbletea_menus');
    }
};
