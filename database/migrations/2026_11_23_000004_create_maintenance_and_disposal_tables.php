<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('damage_reports', function (Blueprint $table) {
            $table->id();
            $table->string('report_number', 50)->unique();
            $table->foreignId('asset_id')->constrained('assets')->restrictOnDelete();
            $table->foreignId('reported_by')->constrained('users')->restrictOnDelete();
            $table->date('report_date');
            $table->enum('urgency', ['Rendah', 'Sedang', 'Tinggi'])->default('Sedang');
            $table->text('description');
            $table->string('photo_path')->nullable();
            $table->enum('status', ['Dilaporkan', 'Diproses', 'Selesai'])->default('Dilaporkan');
            $table->timestamps();
        });

        Schema::create('maintenance_tickets', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 50)->unique();
            $table->foreignId('damage_report_id')->nullable()->constrained('damage_reports')->nullOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->restrictOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('diagnosis')->nullable();
            $table->text('action_taken')->nullable();
            $table->enum('status', ['Dilaporkan', 'Diagnosa', 'Dalam Perbaikan', 'Selesai', 'Tidak Dapat Diperbaiki'])->default('Dilaporkan');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->boolean('disposal_recommended')->default(false);
            $table->text('disposal_reason')->nullable();
            $table->timestamps();
        });

        // Add foreign key constraint to outbounds.maintenance_ticket_id
        Schema::table('outbounds', function (Blueprint $table) {
            $table->foreign('maintenance_ticket_id')->references('id')->on('maintenance_tickets')->nullOnDelete();
        });

        Schema::create('maintenance_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_ticket_id')->constrained('maintenance_tickets')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->decimal('quantity', 10, 2);
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('disposal_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_number', 50)->unique();
            $table->foreignId('asset_id')->constrained('assets')->restrictOnDelete();
            $table->foreignId('proposed_by')->constrained('users')->restrictOnDelete();
            $table->enum('disposal_method', ['Jual', 'Hibah', 'Musnahkan'])->default('Musnahkan');
            $table->decimal('estimated_residual_value', 15, 2)->default(0);
            $table->decimal('repair_cost_estimate', 15, 2)->default(0);
            $table->decimal('asset_value', 15, 2)->default(0);
            $table->text('reason');
            $table->text('technician_recommendation')->nullable();
            $table->enum('status', ['Diajukan', 'Disetujui', 'Ditolak'])->default('Diajukan');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_notes')->nullable();
            $table->timestamp('executed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disposal_proposals');
        Schema::dropIfExists('maintenance_parts');
        Schema::table('outbounds', function (Blueprint $table) {
            $table->dropForeign(['maintenance_ticket_id']);
        });
        Schema::dropIfExists('maintenance_tickets');
        Schema::dropIfExists('damage_reports');
    }
};
