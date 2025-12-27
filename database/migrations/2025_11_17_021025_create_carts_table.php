<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(1);
            // Kolom untuk jasa print
            $table->string('file_path')->nullable();
            $table->enum('paper_size', ['A2', 'A3', 'A4'])->nullable();
            $table->boolean('binding')->default(false);
            $table->text('print_notes')->nullable();
            $table->integer('page_count')->default(1);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
};