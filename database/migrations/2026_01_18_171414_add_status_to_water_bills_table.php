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
        Schema::table('water_bills', function (Blueprint $table) {
            $table->string('month_year')->nullable()->after('water_bill');
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('set null')->after('month_year');
            $table->enum('payment_status', ['paid', 'unpaid', 'partial'])->default('unpaid')->after('tenant_id');
            $table->date('paid_date')->nullable()->after('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('water_bills', function (Blueprint $table) {
            $table->dropColumn(['month_year', 'tenant_id', 'payment_status', 'paid_date']);
        });
    }
};
