<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('religious_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('speaker');
            $table->dateTime('event_date')->index();
            $table->string('location');
            $table->longText('description');
            $table->string('category')->index();
            $table->enum('status', ['akan_datang', 'berlangsung', 'selesai'])->default('akan_datang')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('religious_events');
    }
};
