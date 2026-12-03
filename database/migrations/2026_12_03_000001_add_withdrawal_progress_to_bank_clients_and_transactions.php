<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bank_clients', function (Blueprint $table) {
            $table->unsignedTinyInteger('withdrawal_stop_percent')
                ->nullable()
                ->after('can_receive_otp_email');
            $table->text('withdrawal_stop_message')
                ->nullable()
                ->after('withdrawal_stop_percent');
        });

        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->unsignedTinyInteger('progress_percent')
                ->default(0)
                ->after('approved_by_admin');
            $table->text('stop_message')
                ->nullable()
                ->after('progress_percent');
        });
    }

    public function down(): void
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->dropColumn(['progress_percent', 'stop_message']);
        });

        Schema::table('bank_clients', function (Blueprint $table) {
            $table->dropColumn(['withdrawal_stop_percent', 'withdrawal_stop_message']);
        });
    }
};
