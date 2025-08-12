<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birthday_wishes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('birthday_id');
            $table->date('birthday_date');
            $table->string('wish')->nullable();
            $table->timestamps();

            $table->foreign('birthday_id')->references('id')->on('birthdays')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birthday_wishes');
    }
};
