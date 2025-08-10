<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessagesTable extends Migration
{
    public function up()
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');         // Nom contact
            $table->string('email');        // Email
            $table->string('phone')->nullable();  // Téléphone optionnel
            $table->string('subject');      // Sujet message
            $table->text('content');        // Contenu message
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('messages');
    }
}
