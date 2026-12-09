<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Refuse to truncate existing profiles when applying the specification's limits.
        foreach (DB::table('users')->select(['name', 'email'])->cursor() as $user) {
            if (mb_strlen($user->name) > 150 || mb_strlen($user->email) > 50) {
                throw new RuntimeException('Existing user profiles exceed the API limits. Shorten names to 150 and emails to 50 characters before migrating.');
            }
        }
        if (DB::table('users')->whereNull('gender_id')->exists()) {
            $genderId = DB::table('genders')->where('name', 'Не указан')->value('id')
                ?? DB::table('genders')->insertGetId(['name' => 'Не указан']);
            DB::table('users')->whereNull('gender_id')->update(['gender_id' => $genderId]);
        }
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['gender_id']);
            $table->renameColumn('name', 'fio');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('fio', 150)->change();
            $table->string('email', 50)->change();
            $table->unsignedBigInteger('gender_id')->nullable(false)->change();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->foreign('gender_id')->references('id')->on('genders')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['gender_id']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('fio', 255)->change();
            $table->string('email', 255)->change();
            $table->unsignedBigInteger('gender_id')->nullable()->change();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('fio', 'name');
            $table->foreign('gender_id')->references('id')->on('genders')->nullOnDelete();
        });
    }
};
