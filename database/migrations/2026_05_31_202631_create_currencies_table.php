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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 3)->unique();
            $table->string('name');
            $table->text('country')->nullable();
            $table->string('flag', 10)->nullable();
            $table->string('flag_png', 2048)->nullable();
            $table->string('flag_svg', 2048)->nullable();
            $table->string('symbol', 10)->nullable();
            $table->decimal('rate', 18, 8)->default(1.00000000);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
