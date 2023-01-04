<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->enum('name', ['computer', 'electrical', 'mechanical']);
            $table->text('description');
            $table->string('photo');
            $table->string('qualification');
            $table->text('entry_requirements');
            $table->text('graduation_requirements');
            $table->enum('type', ['undergraduate', 'postgraduate']);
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
        Schema::dropIfExists('departments');
    }
}