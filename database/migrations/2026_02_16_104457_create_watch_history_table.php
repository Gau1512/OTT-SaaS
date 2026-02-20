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
       Schema::create('watch_history', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignId('viewer_id')->constrained('viewer_accounts')->cascadeOnDelete();
    $table->foreignId('content_id')->constrained()->cascadeOnDelete();
    $table->integer('progress_seconds')->default(0);
    $table->timestamp('last_watched')->nullable();
    $table->timestamps();

    $table->index(['viewer_id','content_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('watch_history');
    }
};
