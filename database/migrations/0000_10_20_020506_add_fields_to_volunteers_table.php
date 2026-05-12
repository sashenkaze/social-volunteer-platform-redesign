<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('volunteers', function (Blueprint $table) {
            $table->string('gender', 10)->nullable()->after('institute');
            $table->string('phone', 20)->nullable()->after('gender');
            $table->string('profile_photo')->nullable()->after('phone');
            $table->text('description')->nullable()->after('profile_photo');
            $table->string('cv')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('volunteers', function (Blueprint $table) {
            $table->dropColumn(['gender', 'phone', 'profile_photo', 'description', 'cv']);
        });
    }
};
