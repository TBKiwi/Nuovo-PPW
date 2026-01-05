<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('authors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publication_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('order');              // ordine degli autori
            $table->boolean('is_corresponding')->default(false); // autore corrispondente
            $table->timestamps();

            $table->unique(['publication_id', 'user_id']); // evita duplicati
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('authors');
    }
};

