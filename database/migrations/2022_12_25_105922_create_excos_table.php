<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExcosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('excos', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('post');
            $table->enum('type', ['cotechsa', 'computer', 'electrical', 'mechanical']);
            $table->string('photo');
            $table->string('academic_year');
            $table->integer('pos');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('excos');
    }
}
