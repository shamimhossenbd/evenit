<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('title')->nullable();
            $table->string('subtitle1')->nullable();
            $table->string('subtitle2')->nullable();
            $table->string('subtitle3')->nullable();
            $table->text('description')->nullable();
            $table->string('description1')->nullable();
            $table->string('description2')->nullable();
            $table->string('description3')->nullable();
            $table->string('quality')->nullable();
            $table->string('professional')->nullable();
            $table->string('button_link')->nullable();
            $table->string('image')->nullable();
            $table->string('breadcrumb_image')->nullable();
            
            $table->string('about_title')->nullable();
            $table->string('project_completed')->nullable();
            $table->string('project_completed_number')->nullable();
            $table->string('team_member')->nullable();
            $table->string('team_member_number')->nullable();
            $table->string('clients_worldwide')->nullable();
            $table->string('clients_worldwide_number')->nullable();
            $table->string('winning_universal')->nullable();
            $table->string('winning_universal_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};
