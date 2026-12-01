<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketing_consents', function (Blueprint $table) {
            $table->id();
            $table->string('consent_type');
            $table->string('name', 200)->nullable();
            $table->string('email', 255)->nullable();
            $table->string('phone', 50)->nullable();
            $table->timestamps();

            $table->index(['consent_type', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketing_consents');
    }
};
