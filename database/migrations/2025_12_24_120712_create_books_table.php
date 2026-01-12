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
        Schema::create('tbl_books', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id('book_id');
            $table->string('title', 255);
            $table->string('isbn', 50)->unique();
            $table->string('description')->nullable();
            $table->string('cover_image')->nullable();
            $table->decimal('price', 10, 2);
            $table->foreignId('author_id')
                ->constrained('tbl_authors', 'author_id')
                ->onDelete('cascade');
            $table->foreignId('publisher_id')
                ->constrained('tbl_publishers', 'publisher_id')
                ->onDelete('cascade');
            $table->foreignId('category_id')
                ->constrained('tbl_categories', 'category_id')
                ->onDelete('cascade');
            $table->integer('year_published');
            $table->integer('stock_quantity')->default(0);
            $table->integer('available_quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
