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
            $table->string('photo');
            $table->text('description');
            $table->text('skills');
            $table->string('email');
            $table->string('phone_number');
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('instagram')->nullable();
            $table->text('degrees');
            $table->text('courses')->nullable();
            $table->text('biography');
            $table->text('books_publications')->nullable();
            $table->text('conferences_submits')->nullable();
            $table->text('certifications_trainings')->nullable();
            $table->text('distinctions')->nullable();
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