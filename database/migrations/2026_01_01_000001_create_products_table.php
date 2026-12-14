<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $table->string('sku', 30);
            $table->string('name', 150);
            $table->string('category', 80)->default('Garments');
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('defect_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $table->string('name', 120);
            $table->string('default_severity', 20)->default('Minor');
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('acceptance_criteria', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $table->string('stage', 30); // incoming, in-process, final
            $table->decimal('max_defect_rate', 5, 2);
            $table->string('description', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('acceptance_criteria');
        Schema::dropIfExists('defect_types');
        Schema::dropIfExists('products');
    }
};
