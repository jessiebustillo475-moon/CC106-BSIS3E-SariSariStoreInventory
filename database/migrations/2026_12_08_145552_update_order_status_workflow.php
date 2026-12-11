<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Preserve existing orders by converting completed to fulfilled.
        DB::table('orders')
            ->where('status', 'completed')
            ->update(['status' => 'fulfilled']);

        // Set the default status for new orders.
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status')
                ->default('placed')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Restore the previous status values.
        DB::table('orders')
            ->where('status', 'fulfilled')
            ->update(['status' => 'completed']);

        // Restore the previous default.
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status')
                ->default('completed')
                ->change();
        });
    }
};