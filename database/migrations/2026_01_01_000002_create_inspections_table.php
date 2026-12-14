<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('code', 30)->unique();
            $table->string('stage', 30); // incoming, in-process, final
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('lot', 40);
            $table->date('inspected_at');
            $table->unsignedInteger('sample_qty');
            $table->unsignedInteger('defect_qty');
            $table->boolean('passed');
            $table->text('notes')->nullable();
            $table->foreignId('inspector_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspections');
    }
};
