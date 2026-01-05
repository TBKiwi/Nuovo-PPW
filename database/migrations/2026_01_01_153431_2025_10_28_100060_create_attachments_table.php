<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('attachable_type');  // modello a cui è collegato
            $table->unsignedBigInteger('attachable_id'); // id del modello
            $table->string('path');             // percorso file
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('set null')->nullable();
            $table->timestamps();

            $table->index(['attachable_type', 'attachable_id']); // ottimizza le query polimorfiche
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
