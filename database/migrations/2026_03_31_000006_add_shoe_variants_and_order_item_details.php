<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shoe_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shoe_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });

        Schema::create('shoe_variant_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shoe_variant_id')->constrained()->cascadeOnDelete();
            $table->string('size');
            $table->timestamps();
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('variant_name')->nullable()->after('shoe_id');
            $table->string('variant_size')->nullable()->after('variant_name');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['variant_name', 'variant_size']);
        });

        Schema::dropIfExists('shoe_variant_sizes');
        Schema::dropIfExists('shoe_variants');
    }
};