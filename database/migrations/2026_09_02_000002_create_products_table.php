<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('price');
            $table->foreignId('product_category_id')->constrained()->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->string('size')->nullable();
            $table->string('material')->nullable();
            $table->string('weight')->nullable();
            $table->string('color')->nullable();
            $table->string('image_url')->nullable();
            $table->string('image_url_2')->nullable();
            $table->string('image_url_3')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
