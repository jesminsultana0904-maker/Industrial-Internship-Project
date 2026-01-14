<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfileTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profile', function (Blueprint $table) {
            $table->id();
            $table->string('category');
            $table->string('com_name');
            $table->string('reg_class');
            $table->date('esta_date');
            $table->string('add_lin1');
            $table->string('state');
            $table->string('add_line2');
            $table->string('dist');
            $table->integer('pin_code');
            $table->string('esta_juridi');
            $table->integer('contact');
            $table->string('pan');
            $table->string('email');
            $table->string('gstin');
            $table->string('con_license_no');
            $table->date('con_license_issue_date');
            $table->string('sup_li_no');
            $table->date('sup_li_issue_date');
            $table->date('sup_li_val_upto');
            $table->string('sup_li_issued_by');
            $table->string('lab_li_no');
            $table->date('lab_li_issue_date');
            $table->date('lab_li_val_upto');
            $table->string('lab_li_issued_by');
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
        Schema::dropIfExists('profile');
    }
}
