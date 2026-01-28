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
        Schema::create('gini_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gini_category_id');
            $table->string('name');
            $table->unsignedBigInteger('parent_id')->nullable()->constrained('gini_categories');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gini_categories');
    }
};
