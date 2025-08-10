<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServicesTable extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');                  // Nom du service
            $table->text('description')->nullable(); // Description
            $table->string('technologies')->nullable(); // Technologies utilisées
            $table->string('icon')->nullable(); // Icône Font Awesome
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
}
