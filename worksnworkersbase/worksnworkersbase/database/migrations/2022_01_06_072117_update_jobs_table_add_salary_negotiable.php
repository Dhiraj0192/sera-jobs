<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateJobsTableAddSalaryNegotiable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->boolean('salary_negotiable')->default(0)->after('category_id');
            $table->float('min_salary')->nullable()->change();

            $table->integer('experience')->nullable()->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn('salary_negotiable');
            $table->float('min_salary')->nullable(false)->change();

            $table->integer('experience')->nullable()->default(null)->change();
        });
    }
}
