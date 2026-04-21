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
        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image');
            $table->text('introduction');
            $table->text('summary');
            $table->text('detail');
            $table->json('detailEx')->nullable();
            $table->json('benefits')->nullable();
            $table->json('challenges')->nullable();
            $table->text('future');
            $table->text('conclusion');
            $table->string('publishedOn');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
