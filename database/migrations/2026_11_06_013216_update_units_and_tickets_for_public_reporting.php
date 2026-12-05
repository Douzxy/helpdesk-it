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
        Schema::table('units', function (Blueprint $table) {
            if (! Schema::hasColumn('units', 'code')) {
                $table->string('code', 20)->nullable()->after('id');
            }
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->unsignedBigInteger('owner_id')->nullable()->change();

            if (! Schema::hasColumn('tickets', 'ticket_number')) {
                $table->string('ticket_number', 50)->nullable()->index()->after('id');
            }
            if (! Schema::hasColumn('tickets', 'reporter_salutation')) {
                $table->string('reporter_salutation', 10)->nullable()->after('owner_id');
            }
            if (! Schema::hasColumn('tickets', 'reporter_name')) {
                $table->string('reporter_name', 255)->nullable()->after('reporter_salutation');
            }
            if (! Schema::hasColumn('tickets', 'reporter_position')) {
                $table->string('reporter_position', 255)->nullable()->after('reporter_name');
            }
            if (! Schema::hasColumn('tickets', 'reporter_phone')) {
                $table->string('reporter_phone', 50)->nullable()->after('reporter_position');
            }
            if (! Schema::hasColumn('tickets', 'reporter_email')) {
                $table->string('reporter_email', 255)->nullable()->after('reporter_phone');
            }
            if (! Schema::hasColumn('tickets', 'location')) {
                $table->string('location', 255)->nullable()->after('reporter_email');
            }
            if (! Schema::hasColumn('tickets', 'attachments')) {
                $table->json('attachments')->nullable()->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('units', function (Blueprint $table) {
            if (Schema::hasColumn('units', 'code')) {
                $table->dropColumn('code');
            }
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropColumn([
                'ticket_number',
                'reporter_salutation',
                'reporter_name',
                'reporter_position',
                'reporter_phone',
                'reporter_email',
                'location',
                'attachments',
            ]);
        });
    }
};
