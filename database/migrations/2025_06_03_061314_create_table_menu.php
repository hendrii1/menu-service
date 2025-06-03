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
        Schema::create('menus', function (Blueprint $table) {
            $table->id(); // Kolom id yang otomatis menjadi primary key
            $table->string('name'); // Kolom untuk nama menu
            $table->text('description')->nullable(); // Kolom untuk deskripsi menu, bisa null
            $table->decimal('price', 10, 2); // Kolom untuk harga menu dengan tipe decimal (10 digit, 2 desimal)
            $table->timestamps(); // Kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
