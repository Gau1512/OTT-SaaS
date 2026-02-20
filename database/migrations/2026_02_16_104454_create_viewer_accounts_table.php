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
       Schema::create('viewer_accounts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('mobile',20)->nullable();
    $table->string('email')->nullable();
    $table->string('google_id')->nullable();
    $table->enum('status',['active','blocked'])->default('active');
    $table->timestamps();
    $table->softDeletes();

    $table->index(['tenant_id','mobile']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viewer_accounts');
    }
};
