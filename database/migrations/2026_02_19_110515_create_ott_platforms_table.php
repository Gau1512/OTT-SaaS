<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ott_platforms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained()
                  ->onDelete('cascade');

            $table->string('platform_name');
            $table->string('subdomain')->unique();
            $table->string('custom_domain')->nullable();

            $table->boolean('web_enabled')->default(false);
            $table->boolean('android_enabled')->default(false);
            $table->boolean('ios_enabled')->default(false);
            $table->boolean('smart_tv_enabled')->default(false);

            $table->string('default_language');
            $table->string('content_category'); 

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ott_platforms');
    }
};
