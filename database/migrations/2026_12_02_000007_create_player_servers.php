<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_servers', function (Blueprint $table) {
            $table->string('name', 100)->primary();
        });

        DB::table('player_servers')->insertUsing(
            ['name'],
            DB::table('players')->select('server')->whereNotNull('server')->where('server', '<>', '')->distinct(),
        );

        Schema::table('questionnaire', function (Blueprint $table) {
            $table->string('default_server', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('questionnaire', function (Blueprint $table) {
            $table->dropColumn('default_server');
        });

        Schema::dropIfExists('player_servers');
    }
};
