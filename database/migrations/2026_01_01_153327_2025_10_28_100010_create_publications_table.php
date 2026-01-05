<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type');             // es: article, conference, book
            $table->string('venue')->nullable(); // rivista o conferenza
            $table->string('doi')->nullable();   // Digital Object Identifier
            $table->string('status')->nullable();          // es: draft, submitted, published
            $table->date('target_deadline')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('publications');
    }
};
