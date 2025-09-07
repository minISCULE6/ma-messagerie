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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_id', 'from')->references('id')->on('users')->onDelete('cascade'); // enregistrer la colonne from_id comme clée étrangère provenant de la table users
            $table->foreignId('to_id', 'to')->references('id')->on('users')->onDelete('cascade'); // enregistrer la colonne from_id comme clée étrangère provenant de la table users
            $table->text('content');
            $table->dateTime('read_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
