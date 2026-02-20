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
       Schema::create('transactions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignId('viewer_id')->nullable()->constrained('viewer_accounts')->nullOnDelete();
    $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
    $table->string('gateway_name');
    $table->enum('transaction_type',['subscription','purchase','refund','adjustment']);
    $table->decimal('amount',10,2);
    $table->string('currency',10);
    $table->enum('status',['pending','success','failed','refunded'])->default('pending');
    $table->string('gateway_transaction_id')->nullable();
    $table->string('reference_id')->nullable();
    $table->json('metadata')->nullable();
    $table->timestamps();

    $table->index(['tenant_id','status']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
