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
        Schema::create('ta_seminars', function (Blueprint $table) {
            $table->id();
            $table->date('date')->nullable();
            $table->integer('watcher_quota')->default(8);
            $table->tinyInteger('is_finished')->default(0);
            $table->foreignId('ta_log_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('seminar_hour_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('seminar_place_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('ta_seminar_status_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('ta_seminars');
    }
};
