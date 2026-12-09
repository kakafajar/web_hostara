<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 160);
            $table->string('plan_slug', 40);
            $table->string('billing_cycle', 20);
            $table->unsignedInteger('quoted_amount_idr');
            $table->string('domain', 253)->nullable();
            $table->timestamp('consent_at');
            $table->string('status', 20)->default('new');
            $table->timestamps();

            $table->index(['email', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
