<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Simple rule-based workflow automation (trigger -> action)
        Schema::create('workflow_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('trigger_event');   // matter.created, invoice.overdue, lead.created...
            $table->string('action');          // create_task, send_email, notify_user, create_deadline
            $table->json('action_config')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('run_count')->default(0);
            $table->timestamp('last_run_at')->nullable();
            $table->timestamps();
        });

        // Compliance register / checklist
        Schema::create('compliance_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();   // AML, KYC, data-protection, licensing
            $table->text('description')->nullable();
            $table->string('frequency')->nullable();  // once, monthly, quarterly, annually
            $table->date('due_date')->nullable();
            $table->date('completed_date')->nullable();
            $table->string('status')->default('pending'); // pending, in_progress, compliant, overdue
            $table->foreignId('responsible_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compliance_items');
        Schema::dropIfExists('workflow_rules');
    }
};
