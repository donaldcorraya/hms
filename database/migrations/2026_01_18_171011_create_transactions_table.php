<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
            $table->foreignId('house_id')->constrained()->onDelete('cascade');
            $table->foreignId('flat_id')->nullable()->constrained('flats')->onDelete('set null');
            $table->string('month', 7); // Format: YYYY-MM
            $table->decimal('house_rent', 10, 2)->default(0);
            $table->decimal('electric_bill', 10, 2)->default(0);
            $table->decimal('water_bill', 10, 2)->default(0);
            $table->decimal('gas_bill', 10, 2)->default(0);
            $table->decimal('others', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);
            $table->date('payment_date');
            $table->enum('payment_method', ['cash', 'bank', 'online'])->default('cash');
            $table->enum('status', ['paid', 'pending', 'cancelled'])->default('paid');
            $table->string('transaction_reference')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
