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
        Schema::create('pkl_members', function (Blueprint $table) {
            $table->id();
            $table->double('coordinator_score')->default(0);
            $table->tinyInteger('is_accepted')->default(0);
            $table->foreignId('student_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pkl_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pkl_member_role_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pkl_path_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('pkl_members');
    }
};
