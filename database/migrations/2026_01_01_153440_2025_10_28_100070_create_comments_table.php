<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->string('commentable_type');        // modello a cui appartiene il commento
            $table->unsignedBigInteger('commentable_id'); // id del record collegato
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // autore del commento
            $table->text('body');                      // testo del commento
            $table->timestamps();

            $table->index(['commentable_type', 'commentable_id']); // ottimizza le query polimorfiche
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
