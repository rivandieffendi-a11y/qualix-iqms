<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('capas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('code', 30)->unique();
            $table->foreignId('ncr_id')->constrained('ncrs')->cascadeOnDelete();
            $table->json('why');
            $table->text('corrective');
            $table->text('preventive');
            $table->foreignId('pic_id')->constrained('users')->cascadeOnDelete();
            $table->date('due_date');
            $table->string('status', 30)->default('Open'); // Open, In Progress, Closed
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('capas');
    }
};
