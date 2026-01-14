<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('wo_autho');
            $table->string('wo_order_no');
            $table->string('wo_or_date');
            $table->string('com_date');
            $table->string('con_value');
            $table->string('bill_sub');
            $table->string('wo_desc');
            $table->string('st');
            $table->string('ac_com_date');
            $table->string('rem');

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
        Schema::dropIfExists('project');
    }
}
