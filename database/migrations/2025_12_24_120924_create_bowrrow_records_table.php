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
        Schema::create('tbl_borrow_records', function (Blueprint $table) {
            $table->id("borrowing_id");
            $table->unsignedBigInteger("user_id");
            $table->unsignedBigInteger("book_id");
            $table->date("borrow_date");
            $table->date("due_date");
            $table->date("return_date") ->nullable();
            $table->integer("quantity");
            $table->enum("status", ["Borrowed", "Returned", "Late"])->default("Borrowed");
            $table->foreign("user_id")->references("user_id")->on("tbl_users")->onDelete("cascade");
            $table->foreign("book_id")->references("book_id")->on("tbl_books")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bowrrow_records');
    }
};
