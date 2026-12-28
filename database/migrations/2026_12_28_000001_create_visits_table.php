<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();
            $table->char('visitor', 16)->index();      // kunlik anonim identifikator (IP saqlanmaydi)
            $table->string('path', 255);
            $table->string('source', 60)->index();     // Telegram, Instagram, Google, To'g'ridan-to'g'ri ...
            $table->string('referrer', 255)->nullable();
            $table->string('campaign', 100)->nullable();
            $table->char('country_code', 2)->nullable();
            $table->string('country', 80)->nullable();
            $table->string('city', 80)->nullable();
            $table->string('device', 10)->nullable();
            $table->string('browser', 30)->nullable();
            $table->string('os', 20)->nullable();
            $table->string('lang', 5)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};
