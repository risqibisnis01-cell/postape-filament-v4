<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('currency')->default('USD')->after('logo'); // ISO Code
            $table->string('currency_symbol')->default('$')->after('currency'); // Symbol
            $table->string('theme_color')->default('amber')->after('currency_symbol'); // Filament Color Name
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn(['currency', 'currency_symbol', 'theme_color']);
        });
    }
};
