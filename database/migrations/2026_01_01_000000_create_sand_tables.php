<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('address');
            $t->string('mobile', 20)->unique();
            $t->timestamps();
        });
        Schema::create('purchases', function (Blueprint $t) {
            $t->id();
            $t->date('date')->index();
            $t->string('supplier');
            $t->decimal('quantity', 12, 2);
            $t->decimal('rate', 12, 2);
            $t->decimal('total', 14, 2);
            $t->decimal('paid', 14, 2);
            $t->timestamps();
        });
        Schema::create('sales', function (Blueprint $t) {
            $t->id();
            $t->foreignId('customer_id')->constrained()->restrictOnDelete();
            $t->date('date')->index();
            $t->decimal('quantity', 12, 2);
            $t->decimal('rate', 12, 2);
            $t->decimal('total', 14, 2);
            $t->decimal('paid', 14, 2)->default(0);
            $t->date('expected_date')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('sale_id')->constrained()->restrictOnDelete();
            $t->date('date')->index();
            $t->decimal('amount', 14, 2);
            $t->date('next_date')->nullable();
            $t->string('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'sales', 'purchases', 'customers'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
