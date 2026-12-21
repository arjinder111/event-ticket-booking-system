
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->foreignId('ticket_type_id')
                ->nullable()
                ->after('event_id')
                ->constrained('ticket_types')
                ->nullOnDelete();

            $table->unsignedBigInteger('total_amount_paise')
                ->nullable()
                ->after('total_amount');
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {

            $table->dropConstrainedForeignId('ticket_type_id');

            $table->dropColumn('total_amount_paise');
        });
    }
};
