<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ncrs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('code', 30)->unique();
            $table->foreignId('inspection_id')->nullable()->constrained('inspections')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('defect_type_id')->nullable()->constrained('defect_types')->nullOnDelete();
            $table->string('lot', 40);
            $table->string('defect_type', 120);
            $table->unsignedInteger('qty');
            $table->string('severity', 20); // Minor, Major
            $table->string('disposition', 40); // Rework, Scrap, Conditional Acceptance
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->string('status', 30)->default('Open'); // Open, In Progress, Closed
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ncrs');
    }
};
