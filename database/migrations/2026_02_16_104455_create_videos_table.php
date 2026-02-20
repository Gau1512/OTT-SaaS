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
       Schema::create('videos', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignId('content_id')->constrained()->cascadeOnDelete();
    $table->string('bunny_video_id')->nullable();
    $table->string('playback_url',500)->nullable();
    $table->enum('status',['processing','ready','failed'])->default('processing');
    $table->timestamps();

    $table->index(['tenant_id','content_id']);
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
