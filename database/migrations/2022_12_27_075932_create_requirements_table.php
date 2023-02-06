<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequirementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requirements', function (Blueprint $table) {
            $table->id();
            $table->string('ub_calendar')->nullable();
            $table->enum('class', ['level 200', 'level 300', 'level 400', 'masters'])->nullable();
            $table->string('photo')->nullable();
            $table->enum('department', ['computer', 'electrical', 'mechanical'])->nullable();
            $table->string('communique')->nullable();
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
        Schema::dropIfExists('requirements');
    }
}
