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
       Schema::create('payment_gateway_configs', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('gateway_name');
    $table->string('public_key')->nullable();
    $table->string('secret_key')->nullable();
    $table->string('webhook_secret')->nullable();
    $table->json('config')->nullable();
    $table->enum('status',['active','inactive'])->default('active');
    $table->timestamps();

    $table->index('tenant_id');
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateway_configs');
    }
};
