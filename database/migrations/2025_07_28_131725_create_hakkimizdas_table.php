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
        Schema::create('hakkimizdas', function (Blueprint $table) {
            $table->id();
            $table->string('resim')->nullable();
            $table->string('baslik')->nullable();
            $table->text('icerik')->nullable();
            $table->text('text1_icon')->nullable();
            $table->string('text1')->nullable();
            $table->text('text1_icerik')->nullable();
            $table->text('text2_icon')->nullable();
            $table->string('text2')->nullable();
            $table->text('text2_icerik')->nullable();
            $table->text('text3_icon')->nullable();
            $table->string('text3')->nullable();
            $table->text('text3_icerik')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hakkimizdas');
    }
};
