<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_number', 50)->unique();
            $table->date('quotation_date')->index();
            $table->date('valid_until')->nullable();
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
            $table->string('event_name', 150)->nullable();
            $table->date('event_date')->nullable()->index();
            $table->time('event_time')->nullable();
            $table->unsignedInteger('guests')->default(0);
            $table->text('event_address')->nullable();
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('subtotal_amount', 12, 2)->default(0);
            $table->decimal('expected_advance', 12, 2)->default(0);
            $table->string('status', 20)->default('draft')->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained('quotations')->cascadeOnDelete();
            $table->unsignedTinyInteger('row_number');
            $table->foreignId('menu_item_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $table->string('description', 255);
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('quantity', 10, 2)->nullable();
            $table->string('weight', 60)->nullable();
            $table->decimal('addition_amount', 12, 2)->default(0);
            $table->decimal('line_amount', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['quotation_id', 'row_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
        Schema::dropIfExists('quotations');
    }
};
