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
        Schema::table('users', function (Blueprint $table) {

            $table->string('company_name')->nullable()->after('name');
            $table->string('mobile', 20)->nullable()->after('email');
            $table->string('country', 100)->nullable()->after('mobile');
            $table->string('timezone', 100)->nullable()->after('country');

        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'company_name',
                'contact_person_name',
                'mobile',
                'country',
                'timezone'
            ]);
        });
    }
};
