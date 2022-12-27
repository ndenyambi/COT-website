<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStaffTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('post');
            $table->text('description');
            $table->text('skills');
            $table->string('email');
            $table->string('phone_number');
            $table->string('facebook');
            $table->string('twitter');
            $table->string('linkedin');
            $table->text('degrees');
            $table->text('courses');
            $table->text('biography');
            $table->text('books_publications');
            $table->text('conferences_submits');
            $table->text('certifications_trainings');
            $table->text('distinctions');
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
        Schema::dropIfExists('staff');
    }
}