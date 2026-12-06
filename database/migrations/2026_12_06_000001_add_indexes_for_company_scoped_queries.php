<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every query in the app is scoped by company; index the hot paths.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->index(['company_id', 'level', 'points']));
        Schema::table('transactions', function (Blueprint $table) {
            $table->index(['company_id', 'receiver_id', 'created_at']);
            $table->index(['company_id', 'sender_id', 'created_at']);
        });
        Schema::table('departments', fn (Blueprint $table) => $table->index('company_id'));
        Schema::table('purchases', fn (Blueprint $table) => $table->index(['company_id', 'product_id']));
        Schema::table('redeems', fn (Blueprint $table) => $table->index(['company_id', 'user_id']));
        Schema::table('bookings', fn (Blueprint $table) => $table->index(['mentor_id', 'start_date', 'end_date']));
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropIndex(['company_id', 'level', 'points']));
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropIndex(['company_id', 'receiver_id', 'created_at']);
            $table->dropIndex(['company_id', 'sender_id', 'created_at']);
        });
        Schema::table('departments', fn (Blueprint $table) => $table->dropIndex(['company_id']));
        Schema::table('purchases', fn (Blueprint $table) => $table->dropIndex(['company_id', 'product_id']));
        Schema::table('redeems', fn (Blueprint $table) => $table->dropIndex(['company_id', 'user_id']));
        Schema::table('bookings', fn (Blueprint $table) => $table->dropIndex(['mentor_id', 'start_date', 'end_date']));
    }
};
