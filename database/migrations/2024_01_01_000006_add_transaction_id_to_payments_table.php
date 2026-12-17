<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $t) {
            $t->string('transaction_id', 40)->nullable()->unique()->after('payment_status');
        });
    }
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $t) {
            $t->dropUnique(['transaction_id']);
            $t->dropColumn('transaction_id');
        });
    }
};
