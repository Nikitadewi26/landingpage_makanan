<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('menus', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->decimal('price', 10, 2);
        $table->string('image'); // simpan path gambar
        $table->timestamps();
    });
}

};
