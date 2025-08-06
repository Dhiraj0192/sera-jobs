<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->unsignedBigInteger('employer_id');
            $table->unsignedBigInteger('category_id');
            $table->float('min_salary');
            $table->float('max_salary')->nullable();
            $table->integer('experience')->nullable()->comment('months of experience');
            $table->string('location')->nullable();
            $table->longText('description');
            $table->string('job_type');
            $table->string('job_level');
            $table->string('qualification');
            $table->date('deadline');
            $table->integer('vacant_post')->default(1)->comment('no. of seats available');
            $table->integer('views')->default(0);
            $table->boolean('featured')->default(0);
            $table->boolean('status')->default(0);
            $table->timestamps();

            $table->foreign('employer_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onUpdate('cascade')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('jobs');
    }
}
