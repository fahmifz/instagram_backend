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
        Schema::create('stories', function (Blueprint $table) {

            $table->id();

            // Relasi ke tabel user_232183
            $table->unsignedBigInteger('user_id');

            $table->string('image');

            // Story otomatis kadaluarsa setelah 24 jam
            $table->timestamp('expires_at');

            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('user_232183')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stories');
    }
};