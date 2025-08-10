<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectsTable extends Migration
{
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');                 // Titre projet
            $table->text('description')->nullable();
            $table->string('image')->nullable();     // Nom fichier image
            $table->string('technologies')->nullable();
            $table->unsignedBigInteger('team_member_id')->nullable();
            $table->foreign('team_member_id')->references('id')->on('team_members')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('projects');
    }
}
