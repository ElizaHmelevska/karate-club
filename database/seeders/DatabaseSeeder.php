<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Rank;
use App\Models\Training;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        $ranks = [
            ['name' => 'Baltā josta',    'color' => 'white'],
            ['name' => 'Sarkanā josta',  'color' => 'red'],
            ['name' => 'Dzeltenā josta', 'color' => 'yellow'],
            ['name' => 'Oranžā josta',   'color' => 'orange'],
            ['name' => 'Zaļā josta',     'color' => 'green'],
            ['name' => 'Zilā josta',     'color' => 'blue'],
            ['name' => 'Violetā josta',  'color' => 'purple'],
            ['name' => 'Brūnā josta',    'color' => 'brown'],
            ['name' => 'Melnā josta',    'color' => 'black'],
        ];

        foreach ($ranks as $rank) {
            Rank::create($rank);
        }

        $loc1 = Location::create(['name' => 'Sporta zāle "Rīga"',    'address' => 'Brīvības iela 1, Rīga']);
        $loc2 = Location::create(['name' => 'Sporta centrs "Jugla"', 'address' => 'Juglas iela 5, Rīga']);
        Location::create(['name' => 'Meža sporta nams',      'address' => 'Meža prospekts 12, Rīga']);

        $white = Rank::where('color', 'white')->first()->id;
        $brown = Rank::where('color', 'brown')->first()->id;
        $black = Rank::where('color', 'black')->first()->id;

        User::create([
            'name' => 'Admins', 'surname' => 'Sistēma',
            'email' => 'admin@karate.lv', 'password' => Hash::make('password'),
            'role' => 'admin', 'rank_id' => $black, 'gender' => 'Vīrietis', 'birth_year' => 1980,
        ]);

        $janis = User::create([
            'name' => 'Jānis', 'surname' => 'Bērziņš',
            'email' => 'janis@karate.lv', 'password' => Hash::make('password'),
            'role' => 'coach', 'rank_id' => $black, 'gender' => 'Vīrietis', 'birth_year' => 1985,
        ]);

        $anna = User::create([
            'name' => 'Anna', 'surname' => 'Bērziņa',
            'email' => 'anna@karate.lv', 'password' => Hash::make('password'),
            'role' => 'coach', 'rank_id' => $brown, 'gender' => 'Sieviete', 'birth_year' => 1990,
        ]);

        User::create([
            'name' => 'Andris', 'surname' => 'Liepiņš',
            'email' => 'andris@karate.lv', 'password' => Hash::make('password'),
            'role' => 'student', 'rank_id' => $white, 'gender' => 'Vīrietis', 'birth_year' => 2006,
        ]);

        User::create([
            'name' => 'Marta', 'surname' => 'Kalniņa',
            'email' => 'marta@karate.lv', 'password' => Hash::make('password'),
            'role' => 'student', 'rank_id' => $white, 'gender' => 'Sieviete', 'birth_year' => 2005,
        ]);

        Training::create([
            'coach_id' => $janis->id, 'location_id' => $loc1->id,
            'starts_at' => now()->next('Monday')->setTime(10, 0),
            'ends_at'   => now()->next('Monday')->setTime(11, 0),
            'max_students' => 15,
        ]);

        Training::create([
            'coach_id' => $janis->id, 'location_id' => $loc1->id,
            'starts_at' => now()->next('Wednesday')->setTime(10, 0),
            'ends_at'   => now()->next('Wednesday')->setTime(11, 0),
            'max_students' => 15,
        ]);

        Training::create([
            'coach_id' => $anna->id, 'location_id' => $loc2->id,
            'starts_at' => now()->next('Wednesday')->setTime(18, 0),
            'ends_at'   => now()->next('Wednesday')->setTime(20, 0),
            'max_students' => 10,
        ]);

        Training::create([
            'coach_id' => $janis->id, 'location_id' => $loc1->id,
            'starts_at' => now()->next('Friday')->setTime(10, 0),
            'ends_at'   => now()->next('Friday')->setTime(11, 0),
            'max_students' => 15,
        ]);

        $andris = User::where('email', 'andris@karate.lv')->first();
        $marta  = User::where('email', 'marta@karate.lv')->first();
        $yellow = \App\Models\Rank::where('color', 'yellow')->first()->id;

        \App\Models\RankHistory::create([
            'user_id'    => $andris->id,
            'rank_id'    => $white,
            'awarded_by' => $janis->id,
            'exam_date'  => now()->subMonths(8)->toDateString(),
        ]);

        \App\Models\RankHistory::create([
            'user_id'    => $andris->id,
            'rank_id'    => $yellow,
            'awarded_by' => $janis->id,
            'exam_date'  => now()->subMonths(2)->toDateString(),
        ]);

        $andris->update(['rank_id' => $yellow]);

        \App\Models\RankHistory::create([
            'user_id'    => $marta->id,
            'rank_id'    => $white,
            'awarded_by' => $anna->id,
            'exam_date'  => now()->subMonths(3)->toDateString(),
        ]);
    }
}