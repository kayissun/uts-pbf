<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('village_name');
            $table->text('village_address');
            $table->string('village_phone');
            $table->string('village_email');
            $table->string('village_website');
            $table->string('village_logo');
            $table->string('subdistrict_name');
            $table->string('regency_name');
            $table->string('province_name');
            $table->string('official_name');
            $table->string('official_position');
            $table->string('official_phone');
            $table->string('official_email');
            $table->string('official_nipd');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};