<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('birthday_id');
            $table->string('message', 20)->nullable();
            $table->timestamps();
            $table->foreign('birthday_id')->references('id')->on('birthdays')->onDelete('cascade');
        });
        Schema::table('birthdays', function (Blueprint $table) {
            $table->dropColumn('custom_message');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custom_messages');
        Schema::table('birthdays', function (Blueprint $table) {
            $table->string('custom_message', 20)->nullable();
        });
    }
};
