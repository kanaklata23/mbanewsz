<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('join_us_registrations', function (Blueprint $table) {
            $table->integer('id')->autoIncrement();
            $table->string('full_name', 255);
            $table->string('email', 255);
            $table->string('phone', 20);
            $table->string('city', 255);
            $table->string('state', 255)->nullable();
            $table->string('organisation', 255)->nullable();
            $table->unsignedSmallInteger('experience')->nullable();
            $table->string('portfolio', 500)->nullable();
            $table->string('role', 100);
            $table->text('message');
            $table->boolean('consent')->default(true);
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('join_us_registrations');
    }
};