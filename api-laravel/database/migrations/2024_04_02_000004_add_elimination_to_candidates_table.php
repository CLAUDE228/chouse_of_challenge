<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->boolean('is_eliminated')->default(false)->after('total_votes');
            $table->dateTime('eliminated_at')->nullable()->after('is_eliminated');
        });
    }

    public function down()
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn(['is_eliminated', 'eliminated_at']);
        });
    }
};
