<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internal_audits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->string('code', 30)->unique();
            $table->date('audit_date');
            $table->string('area', 120);
            $table->string('iso_clause', 40);
            $table->foreignId('auditor_id')->constrained('users')->cascadeOnDelete();
            $table->string('status', 30)->default('Scheduled'); // Scheduled, In Progress, Report Ready, Closed
            $table->text('summary')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('audit_findings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('internal_audit_id')->constrained('internal_audits')->cascadeOnDelete();
            $table->string('type', 30); // Conformity, Observation, Non-Conformance
            $table->string('clause', 40);
            $table->text('description');
            $table->string('status', 30)->default('Open'); // Open, Closed
            $table->foreignId('ncr_id')->nullable()->constrained('ncrs')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->string('role', 10)->nullable();
            $table->string('title', 150);
            $table->string('message', 255)->nullable();
            $table->string('icon', 40)->default('bell');
            $table->string('link')->nullable();
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->nullable()->constrained('organizations')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('model_type', 80)->nullable();
            $table->unsignedBigInteger('model_id')->nullable();
            $table->string('old_status', 40)->nullable();
            $table->string('new_status', 40)->nullable();
            $table->string('action', 255);
            $table->timestamp('changed_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('audit_findings');
        Schema::dropIfExists('internal_audits');
    }
};
