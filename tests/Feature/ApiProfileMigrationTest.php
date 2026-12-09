<?php

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

test('profile migration preserves legacy users and provides their missing gender', function () {
    $migration = require database_path('migrations/2026_12_09_090000_align_user_profile_with_api_spec.php');
    $migration->down();
    $id = DB::table('users')->insertGetId([
        'name' => 'Legacy Person', 'email' => 'legacy@example.test', 'password' => Hash::make('old-password'),
        'gender_id' => null, 'created_at' => now(), 'updated_at' => now(),
    ]);
    $migration->up();
    $user = User::findOrFail($id);
    expect(Schema::hasColumn('users', 'fio'))->toBeTrue()
        ->and(Schema::hasColumn('users', 'name'))->toBeFalse()
        ->and($user->fio)->toBe('Legacy Person')->and($user->name)->toBe('Legacy Person')
        ->and($user->gender->name)->toBe('Не указан')
        ->and(Hash::check('old-password', $user->password))->toBeTrue();
});
