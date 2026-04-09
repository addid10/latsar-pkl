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
        Schema::create('pkl_news_reports', function (Blueprint $table) {
            $table->id();
            $table->double('score')->nullable();
            $table->tinyInteger('is_passed')->default(0);
            $table->string('remaining_time')->nullable();
            $table->foreignId('pkl_seminar_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pkl_seminar_result_id')->nullable()->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('pkl_news_reports');
    }
};
