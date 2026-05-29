<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProfileTable extends Migration {
    public function up() {
        Schema::create('profile', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('tagline')->default('Fullstack Developer');
            $table->text('bio');
            $table->string('photo')->nullable();
            $table->string('email');
            $table->string('github_url')->nullable();
            $table->string('linkedin_url')->nullable();
            $table->string('location')->default('Karawang');
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('profile'); }
}