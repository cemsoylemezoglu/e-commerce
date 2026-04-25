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
        Schema::create('uruns', function (Blueprint $table) {
            $table->id();
            $table->string('isim')->nullable();
            $table->string('slug')->nullable();
            $table->string('resim')->nullable();
            $table->unsignedBigInteger('kategori_id')->nullable();
            $table->text('kisa_yazi')->nullable();
            $table->double('price',8,2)->nullable();
            $table->string('beden')->nullable();
            $table->string('renk')->nullable();
            $table->integer('adet')->nullable();
            $table->enum('status',['0','1'])->default('0');
            $table->longtext('icerik')->nullable();
            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uruns');
    }
};
