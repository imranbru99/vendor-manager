<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_cards', function (Blueprint $table) {
            $table->id();
            $table->string('vendor');
            $table->string('supplies');
            $table->unsignedInteger('terms_days')->default(0);
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_cards');
    }
};
