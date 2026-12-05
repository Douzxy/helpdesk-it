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
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('transfer_target_id')->nullable()->after('responsible_id')->constrained('users')->nullOnDelete();
            $table->foreignId('transfer_requested_by')->nullable()->after('transfer_target_id')->constrained('users')->nullOnDelete();
            $table->string('transfer_status', 30)->nullable()->after('transfer_requested_by'); // pending, approved, rejected, direct
            $table->text('transfer_reason')->nullable()->after('transfer_status');
            $table->timestamp('transferred_at')->nullable()->after('transfer_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropForeign(['transfer_target_id']);
            $table->dropForeign(['transfer_requested_by']);
            $table->dropColumn([
                'transfer_target_id',
                'transfer_requested_by',
                'transfer_status',
                'transfer_reason',
                'transferred_at',
            ]);
        });
    }
};

