<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->boolean('admin')->default(false));
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->string('period');
            foreach (['USD', 'INR', 'EUR'] as $currency) {
                $table->unsignedBigInteger($currency);
            }
        });
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->uuid('checkout_key')->unique();
            $table->string('currency', 3);
            $table->unsignedBigInteger('total');
            $table->json('items');
            $table->json('billing');
            $table->string('status')->default('pending');
            $table->timestamps();
        });
        Schema::create('settings', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->text('value');
        });
        Schema::create('credits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->string('currency', 3);
            $table->bigInteger('amount');
            $table->string('reference')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['credits', 'settings', 'orders', 'plans'] as $name) {
            Schema::dropIfExists($name);
        }
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('admin'));
    }
};
