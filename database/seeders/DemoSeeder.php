<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\Film;
use App\Models\Gender;
use App\Models\Rating;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new LogicException('Demo data must only be loaded in a development or testing environment.');
        }

        DB::transaction(function () {
            $this->call([GenderSeeder::class, CountrySeeder::class, CategorySeeder::class]);
            $users = [];
            foreach ($this->fixture('users') as $row) {
                $user = User::withTrashed()->firstOrCreate(['email' => $row['email']], [
                    'fio' => $row['fio'], 'password' => $row['password'], 'birthday' => $row['birthday'],
                    'gender_id' => Gender::where('name', $row['gender'])->firstOrFail()->id,
                ]);
                $this->initialState($user, $row);
                $users[$row['key']] = $user;
            }

            $films = [];
            foreach ($this->fixture('films') as $row) {
                $film = Film::withTrashed()->firstOrCreate(['name' => $row['name']], [
                    'country_id' => Country::where('name', $row['country'])->firstOrFail()->id,
                    'duration' => $row['duration'], 'year_of_issue' => $row['year_of_issue'], 'age' => $row['age'],
                    'link_img' => $this->mediaUrl($row['link_img']), 'link_kinopoisk' => $row['link_kinopoisk'], 'link_video' => $this->mediaUrl($row['link_video']),
                ]);
                if ($film->wasRecentlyCreated) {
                    $film->categories()->sync(Category::whereIn('name', $row['categories'])->pluck('id'));
                }
                $this->initialState($film, $row);
                $films[$row['key']] = $film;
            }

            foreach ($this->fixture('reviews') as $row) {
                $review = Review::withTrashed()->firstOrCreate([
                    'user_id' => $users[$row['user']]->id, 'film_id' => $films[$row['film']]->id, 'message' => $row['message'],
                ], ['is_approved' => $row['is_approved']]);
                $this->initialState($review, $row);
            }

            foreach ($this->fixture('ratings') as $row) {
                $rating = Rating::firstOrCreate([
                    'user_id' => $users[$row['user']]->id, 'film_id' => $films[$row['film']]->id,
                ], ['ball' => $row['ball']]);
                $this->initialState($rating, $row);
            }
        });
    }

    private function fixture(string $name): array
    {
        return json_decode(file_get_contents(database_path('fixtures/demo/'.$name.'.json')), true, flags: JSON_THROW_ON_ERROR);
    }

    private function mediaUrl(?string $path): ?string
    {
        return $path && str_starts_with($path, '/') ? rtrim(config('app.url'), '/').$path : $path;
    }

    private function initialState(Model $model, array $row): void
    {
        if (! $model->wasRecentlyCreated) {
            return;
        }
        $model->forceFill(['created_at' => $row['created_at'], 'updated_at' => $row['created_at']])->saveQuietly();
        if ($row['deleted'] ?? false) {
            $model->delete();
        }
    }
}
