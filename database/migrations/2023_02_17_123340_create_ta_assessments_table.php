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
        Schema::create('ta_assessments', function (Blueprint $table) {
            $table->id();
            $table->double('presentation')->default(0);
            $table->double('literature')->default(0);
            $table->double('answer_accuracy')->default(0);
            $table->double('answer_technique')->default(0);
            $table->text('description')->nullable();
            $table->foreignId('ta_examiner_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('ta_news_report_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('ta_assessments');
    }
};
