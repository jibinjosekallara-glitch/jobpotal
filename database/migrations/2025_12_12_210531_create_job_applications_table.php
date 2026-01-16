<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateJobApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('job_applications', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('job_id')->index();
            $table->string('name', 255);
            $table->string('email', 255)->index();
            $table->string('resume')->nullable(); // storage path
            $table->bigInteger('createtime')->nullable(); // your Unix timestamp style
            $table->string('createip', 50)->nullable();
            $table->tinyInteger('status')->default(1); // e.g., 1 = new, 2 = reviewed
            // Optional foreign key (uncomment if you want FK constraint)
            // $table->foreign('job_id')->references('id')->on('jobs')->onDelete('cascade');

            // no Laravel timestamps because you use createtime
        });
    }

    public function down()
    {
        Schema::dropIfExists('job_applications');
    }
}
