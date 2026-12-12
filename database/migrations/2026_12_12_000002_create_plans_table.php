<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 40)->unique();
            $table->string('name', 80);
            $table->string('summary', 255);
            $table->unsignedInteger('monthly_price');
            $table->unsignedInteger('yearly_price');
            $table->string('websites_limit', 40);
            $table->string('nvme_label', 40);
            $table->string('email_limit', 40);
            $table->string('ssl_label', 60);
            $table->string('backup_label', 60);
            $table->json('highlights');
            $table->boolean('is_recommended')->default(false);
            $table->string('badge_label', 40)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plans');
    }
};
