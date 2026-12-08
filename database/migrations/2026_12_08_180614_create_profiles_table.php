<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->string('display_name');
            $table->string('full_name');
            $table->string('birthday');
            $table->string('headline');
            $table->text('bio');
            $table->string('status_text')->default('Online • Sẵn sàng kết nối');
            $table->string('location')->default('Việt Nam');
            $table->json('hobbies')->nullable();
            $table->string('facebook_url');
            $table->string('facebook_handle');
            $table->string('discord_handle');
            $table->string('email');
            $table->longText('avatar_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
