<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voice_cards', function (Blueprint $table) {
            $table->id();
            $table->text('comment')->nullable();
            $table->unsignedInteger('score')->default(0);
            $table->string('page');
            $table->date('on_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voice_cards');
    }
};
