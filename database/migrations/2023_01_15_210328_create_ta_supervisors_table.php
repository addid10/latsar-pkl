<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ta_supervisors', function (Blueprint $table) {
            $table->id();
            $table->string('role');
            $table->tinyInteger('is_approved')->nullable();
            $table->foreignId('ta_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('lecturer_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('ta_supervisors');
    }
};
