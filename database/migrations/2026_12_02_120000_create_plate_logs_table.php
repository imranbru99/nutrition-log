<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plate_logs', function (Blueprint $table) {
            $table->id();
            $table->string('meal');
            $table->string('protein');
            $table->boolean('plants')->default(false);
            $table->boolean('home_cooked')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plate_logs');
    }
};
