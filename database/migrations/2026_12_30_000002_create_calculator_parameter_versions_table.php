<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calculator_parameter_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parameter_id')->constrained('calculator_parameters')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->decimal('value', 24, 6);
            $table->decimal('previous_value', 24, 6)->nullable();
            $table->date('effective_date')->nullable();
            $table->string('source')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['parameter_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calculator_parameter_versions');
    }
};
