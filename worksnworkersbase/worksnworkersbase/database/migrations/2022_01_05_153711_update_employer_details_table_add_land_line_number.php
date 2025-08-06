<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateEmployerDetailsTableAddLandLineNumber extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employer_details', function (Blueprint $table) {
            $table->string('land_line_number')->nullable()->after('established_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employer_details', function (Blueprint $table) {
            $table->dropColumn('land_line_number');
        });
    }
}
