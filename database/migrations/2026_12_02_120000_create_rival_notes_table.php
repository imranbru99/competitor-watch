<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rival_notes', function (Blueprint $table) {
            $table->id();
            $table->string('rival');
            $table->text('changed')->nullable();
            $table->date('on_date')->nullable();
            $table->boolean('matters')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rival_notes');
    }
};
