<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('basts', function (Blueprint $table) {
            $table->id();
            $table->string('bast_number', 60)->unique();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignId('invoice_id')->nullable()->constrained('invoices')->nullOnDelete();
            $table->date('handover_date');
            $table->string('first_party_name');
            $table->string('first_party_position')->default('Project Manager');
            $table->string('first_party_company')->default('Teras Buzzer');
            $table->string('second_party_name');
            $table->string('second_party_position')->default('PIC Klien');
            $table->string('second_party_company');
            $table->text('summary')->nullable();
            $table->string('condition_status', 40)->default('baik');
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('draft');
            $table->longText('first_party_signature')->nullable();
            $table->longText('second_party_signature')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['status', 'handover_date']);
        });

        Schema::create('bast_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bast_id')->constrained('basts')->cascadeOnDelete();
            $table->string('item_name');
            $table->text('specification')->nullable();
            $table->decimal('quantity', 12, 2)->default(1);
            $table->string('unit', 40)->default('Paket');
            $table->string('condition', 60)->default('Baik & Sesuai');
            $table->text('notes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bast_items');
        Schema::dropIfExists('basts');
    }
};
