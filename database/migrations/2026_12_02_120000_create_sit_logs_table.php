<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sit_logs', function (Blueprint $table) {
            $table->id();
            $table->string('week_label');
            $table->date('week_of')->nullable();
            $table->unsignedInteger('total_minutes')->default(0);
            $table->unsignedInteger('sits')->default(0);
            $table->string('hindrance');
            $table->boolean('retreat_week')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sit_logs');
    }
};
