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
        Schema::create('pkl_news_report_examiner_signatures', function (Blueprint $table) {
            $table->id();
            $table->string('signature_file')->nullable();
            $table->foreignId('pkl_examiner_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pkl_news_report_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('pkl_news_report_examiner_signatures');
    }
};
