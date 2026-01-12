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
        Schema::create('tbl_fines', function (Blueprint $table) {
            $table->id("fine_id");
            $table->unsignedBigInteger("borrowing_id");
            $table->decimal("amount",10,2);
            $table->enum("paid_status", ['Paid', 'Unpaid'])->default('Unpaid');
            $table->foreign("borrowing_id")->references("borrowing_id")->on("tbl_borrow_records")->onDelete("cascade");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
