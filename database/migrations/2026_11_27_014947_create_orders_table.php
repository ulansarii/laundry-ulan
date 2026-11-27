<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_code')->unique();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->string('service_name');
            $table->decimal('quantity', 8, 2);
            $table->string('package_type')->default('regular');
            $table->integer('total_amount');
            $table->string('status')->default('queued');
            $table->boolean('is_paid')->default(false);
            $table->timestamp('due_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
