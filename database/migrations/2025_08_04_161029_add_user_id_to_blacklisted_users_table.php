<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('blacklisted_users', function (Blueprint $table) {
            // Adiciona a coluna user_id, que pode ser nula, é única e tem uma restrição de chave estrangeira.
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('users')
                ->onDelete('cascade') // Se o usuário for deletado, a entrada na blacklist também é.
                ->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('blacklisted_users', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
