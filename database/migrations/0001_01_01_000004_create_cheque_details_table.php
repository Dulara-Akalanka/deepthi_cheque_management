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
        Schema::create('cheque_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bank_id')->constrained('bank_details')->onDelete('cascade');
            $table->date('date');
            $table->string('company_name');
            $table->decimal('amount', 15, 2);
            $table->string('cheque_no');
            $table->boolean('cheque_settle')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cheque_details');
    }
};
