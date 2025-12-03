<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('poll_id')->constrained()->onDelete('cascade');
            
            // PERUBAHAN DI SINI:
            // Ganti 'poll_option_id' menjadi 'choice_id' untuk konsisten dengan model
            $table->foreignId('choice_id')->constrained('poll_choices')->onDelete('cascade');
            
            $table->timestamp('voted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('votes');
    }
};