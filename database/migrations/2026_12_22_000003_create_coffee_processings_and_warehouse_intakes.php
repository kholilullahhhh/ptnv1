<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coffee_processings', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->foreignId('processor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('source_lot_id')->constrained('coffee_lots')->restrictOnDelete();
            $table->foreignId('output_lot_id')->nullable()->unique()->constrained('coffee_lots')->nullOnDelete();
            $table->foreignId('cooperative_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('process_type', 40); // fine_robusta, robusta_6_1
            $table->string('method', 40)->default('washed');
            $table->decimal('input_kg', 12, 2);
            $table->decimal('output_kg', 12, 2);
            $table->decimal('yield_percent', 5, 2)->nullable();
            $table->string('status', 30)->default('processed')->index();
            $table->decimal('qc_score', 5, 2)->nullable();
            $table->foreignId('qc_grade_id')->nullable()->constrained('coffee_grades')->nullOnDelete();
            $table->text('qc_notes')->nullable();
            $table->timestamp('qc_completed_at')->nullable();
            $table->timestamp('handed_over_at')->nullable();
            $table->string('location')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['processor_id', 'status']);
            $table->index(['source_lot_id', 'status']);
        });

        Schema::create('warehouse_intakes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->foreignId('processing_id')->nullable()->constrained('coffee_processings')->nullOnDelete();
            $table->foreignId('lot_id')->constrained('coffee_lots')->restrictOnDelete();
            $table->foreignId('cooperative_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->decimal('quantity_kg', 12, 2);
            $table->string('location')->nullable();
            $table->string('status', 30)->default('received')->index();
            $table->timestamp('received_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['cooperative_id', 'status']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('lot_id')->nullable()->after('origin')->constrained('coffee_lots')->nullOnDelete();
            $table->foreignId('processing_id')->nullable()->after('lot_id')->constrained('coffee_processings')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('processing_id');
            $table->dropConstrainedForeignId('lot_id');
        });

        Schema::dropIfExists('warehouse_intakes');
        Schema::dropIfExists('coffee_processings');
    }
};
