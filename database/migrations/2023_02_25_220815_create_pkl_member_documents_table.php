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
        Schema::create('pkl_member_documents', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('pkl_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('pkl_document_id')->nullable()->constrained()->onUpdate('cascade')->onDelete('cascade');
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
        Schema::dropIfExists('pkl_member_documents');
    }
};
