<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('is_admin');
            $table->decimal('wallet_inr', 12, 2)->default(0)->after('is_active');
            $table->decimal('wallet_usd', 12, 2)->default(0)->after('wallet_inr');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('kind', 20)->default('plan')->after('number'); // plan | wallet_topup
            $table->string('invoice_number', 40)->nullable()->unique()->after('kind');
        });

        // One order can hold several plans (cart checkout).
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('cycle', 20);
            $table->decimal('amount', 12, 2);
            $table->timestamp('service_ends_at')->nullable();
            $table->timestamps();
        });
        // Existing single-plan orders become one-item orders.
        foreach (DB::table('orders')->whereNotNull('plan_id')->get() as $o) {
            DB::table('order_items')->insert([
                'order_id' => $o->id, 'plan_id' => $o->plan_id, 'name' => $o->item_name, 'cycle' => $o->cycle,
                'amount' => $o->subtotal, 'service_ends_at' => $o->service_ends_at, 'created_at' => $o->created_at, 'updated_at' => now(),
            ]);
        }

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('currency', 3);
            $table->string('type', 10); // credit | debit
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->string('source', 20); // recharge | purchase | admin
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->string('note')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['user_id', 'currency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('order_items');
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['invoice_number']);
            $table->dropColumn(['kind', 'invoice_number']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_active', 'wallet_inr', 'wallet_usd']);
        });
    }
};
