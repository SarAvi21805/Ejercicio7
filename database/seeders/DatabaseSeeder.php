<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach ([
            'concert_song',
            'concerts',
            'tours',
            'group_award',
            'awards',
            'song_member',
            'songs',
            'albums',
            'group_member',
            'members',
            'groups',
            'production_companies',
            'agencies',
        ] as $table) {
            DB::table($table)->truncate();
        }

        Schema::enableForeignKeyConstraints();

        $now = now()->toDateTimeString();

        $this->seedAgencies($now);
        $this->seedProductionCompanies($now);
        $this->seedGroupsAndMembers($now);
        $this->seedAlbumsAndSongs($now);
        $this->seedAwards($now);
        $this->seedToursAndConcerts($now);
    }

    private function seedAgencies(string $now): void
    {
        $agencies = [
            ['name' => 'Aurora Music', 'country' => 'South Korea', 'city' => 'Seoul'],
            ['name' => 'Han River Labels', 'country' => 'South Korea', 'city' => 'Seoul'],
            ['name' => 'Nova Beat Entertainment', 'country' => 'South Korea', 'city' => 'Busan'],
            ['name' => 'Blue Moon Studio', 'country' => 'South Korea', 'city' => 'Seoul'],
            ['name' => 'Starfield Creative', 'country' => 'South Korea', 'city' => 'Incheon'],
            ['name' => 'Mirae Sound', 'country' => 'South Korea', 'city' => 'Daegu'],
            ['name' => 'Pulse Factory', 'country' => 'South Korea', 'city' => 'Seoul'],
            ['name' => 'Lunar Stage', 'country' => 'South Korea', 'city' => 'Gwangju'],
            ['name' => 'Neon Wave Agency', 'country' => 'South Korea', 'city' => 'Daejeon'],
            ['name' => 'Orbit House', 'country' => 'South Korea', 'city' => 'Seoul'],
        ];

        foreach ($agencies as $index => $agency) {
            $agencies[$index]['founded_at'] = Carbon::create(1998 + $index, 3, 1)->toDateString();
            $agencies[$index]['website'] = 'https://'.strtolower(str_replace(' ', '', $agency['name'])).'.example';
            $agencies[$index]['created_at'] = $now;
            $agencies[$index]['updated_at'] = $now;
        }

        DB::table('agencies')->insert($agencies);
    }

    private function seedProductionCompanies(string $now): void
    {
        $companies = [
            ['name' => 'Prism Soundworks', 'country' => 'South Korea', 'specialty' => 'Synth pop'],
            ['name' => 'Velvet Room', 'country' => 'South Korea', 'specialty' => 'R&B vocals'],
            ['name' => 'Seoul Mono', 'country' => 'South Korea', 'specialty' => 'Minimal dance'],
            ['name' => 'Echo Harbor', 'country' => 'Japan', 'specialty' => 'Japanese releases'],
            ['name' => 'Chrome Rhythm', 'country' => 'United States', 'specialty' => 'Hip hop'],
            ['name' => 'Glassnote Seoul', 'country' => 'South Korea', 'specialty' => 'Ballads'],
            ['name' => 'Kinetic Lab', 'country' => 'South Korea', 'specialty' => 'EDM'],
            ['name' => 'Dreamline Audio', 'country' => 'South Korea', 'specialty' => 'Acoustic pop'],
            ['name' => 'Satellite Mix', 'country' => 'United Kingdom', 'specialty' => 'Mixing'],
            ['name' => 'Golden Hook', 'country' => 'Sweden', 'specialty' => 'Topline writing'],
            ['name' => 'Signal 808', 'country' => 'South Korea', 'specialty' => 'Trap'],
            ['name' => 'Pearl Studio', 'country' => 'Thailand', 'specialty' => 'SEA collaborations'],
        ];

        foreach ($companies as $index => $company) {
            $companies[$index]['founded_at'] = Carbon::create(2001 + $index, 6, 10)->toDateString();
            $companies[$index]['created_at'] = $now;
            $companies[$index]['updated_at'] = $now;
        }

        DB::table('production_companies')->insert($companies);
    }

    private function seedGroupsAndMembers(string $now): void
    {
        $groupNames = [
            'Aster Nine', 'Velvet Axis', 'Luna Riot', 'Neon Crown', 'Cherry Signal',
            'Orbit Seven', 'Midnight Halo', 'Solar Verse', 'Pixel Bloom', 'Crystal Mode',
            'Echo Unit', 'Nova Kiss', 'Blue Flame', 'Prism Beat', 'Gravity Club',
            'Golden Rush', 'Moonlit Code', 'Ruby Stage', 'Hyper Lily', 'Starlit Wave',
            'Silver Pulse', 'Mirage Five', 'Pink Circuit', 'Vivid Seoul', 'Dream Atlas',
            'Kinetic Rose', 'Halo Drive', 'Sonic Pearl', 'Iris Room', 'Bloom Theory',
            'Mango Shift', 'Night Arcade', 'Cloud Verse', 'Opal Beat', 'Zero Bloom',
            'Candy Metro', 'Twin Orbit', 'Cosmic Note', 'Aqua Fever', 'Signal Day',
            'Rose Quartz', 'Turbo Mint', 'Venus Line', 'Melody Lab', 'Jade Motion',
            'Cobalt Star', 'Firefly Crew', 'Muse Point', 'Diamond Echo', 'Nova Parade',
        ];

        $concepts = ['retro', 'teen crush', 'dark pop', 'elegant', 'fresh', 'cyber', 'fantasy'];
        $positions = ['Leader', 'Main Vocal', 'Lead Vocal', 'Main Rapper', 'Main Dancer', 'Visual', 'Maknae'];
        $nationalities = ['Korean', 'Japanese', 'Thai', 'Chinese', 'American', 'Australian', 'Canadian'];

        $groups = [];
        foreach ($groupNames as $index => $name) {
            $groups[] = [
                'agency_id' => ($index % 10) + 1,
                'name' => $name,
                'fandom_name' => str_replace(' ', '', $name).' Hearts',
                'debut_date' => Carbon::create(2010 + ($index % 14), ($index % 12) + 1, 7)->toDateString(),
                'status' => $index % 17 === 0 ? 'hiatus' : 'active',
                'concept' => $concepts[$index % count($concepts)],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        DB::table('groups')->insert($groups);

        $members = [];
        $groupMember = [];

        foreach (DB::table('groups')->orderBy('id')->get() as $groupIndex => $group) {
            for ($slot = 0; $slot < 7; $slot++) {
                $memberNumber = ($groupIndex * 7) + $slot + 1;
                $members[] = [
                    'agency_id' => $group->agency_id,
                    'stage_name' => 'Idol '.$memberNumber,
                    'real_name' => 'Artist '.$memberNumber.' Kim',
                    'birth_date' => Carbon::create(1995 + ($memberNumber % 10), (($slot + 3) % 12) + 1, 12)->toDateString(),
                    'nationality' => $nationalities[($memberNumber + $slot) % count($nationalities)],
                    'debut_date' => $group->debut_date,
                    'is_active' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('members')->insert($members);

        foreach (DB::table('groups')->orderBy('id')->get() as $groupIndex => $group) {
            $firstMemberId = ($groupIndex * 7) + 1;

            for ($slot = 0; $slot < 7; $slot++) {
                $groupMember[] = [
                    'group_id' => $group->id,
                    'member_id' => $firstMemberId + $slot,
                    'position' => $positions[$slot],
                    'is_leader' => $slot === 0,
                    'joined_at' => $group->debut_date,
                    'left_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('group_member')->insert($groupMember);
    }

    private function seedAlbumsAndSongs(string $now): void
    {
        $albumTypes = ['single', 'mini_album', 'studio_album', 'repackage', 'live'];
        $languages = ['Korean', 'Japanese', 'English'];
        $albums = [];

        foreach (DB::table('groups')->orderBy('id')->get() as $group) {
            for ($albumNumber = 1; $albumNumber <= 15; $albumNumber++) {
                $albums[] = [
                    'group_id' => $group->id,
                    'production_company_id' => (($group->id + $albumNumber) % 12) + 1,
                    'title' => 'Era '.$albumNumber.' - '.$group->name,
                    'type' => $albumTypes[$albumNumber % count($albumTypes)],
                    'release_date' => Carbon::parse($group->debut_date)->addMonths($albumNumber * 5)->toDateString(),
                    'physical_sales' => 25000 + ($group->id * 7000) + ($albumNumber * 3500),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($albums, 500) as $chunk) {
            DB::table('albums')->insert($chunk);
        }

        $songs = [];
        foreach (DB::table('albums')->orderBy('id')->get() as $album) {
            for ($track = 1; $track <= 12; $track++) {
                $songs[] = [
                    'album_id' => $album->id,
                    'group_id' => $album->group_id,
                    'production_company_id' => $album->production_company_id,
                    'title' => 'Track '.$track.' / '.$album->title,
                    'track_number' => $track,
                    'duration_seconds' => 175 + (($album->id + $track) % 85),
                    'is_title_track' => $track === 1,
                    'language' => $languages[($album->id + $track) % count($languages)],
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($songs, 1000) as $chunk) {
            DB::table('songs')->insert($chunk);
        }

        $songCredits = [];
        foreach (DB::table('songs')->orderBy('id')->get(['id', 'group_id']) as $song) {
            $firstMemberId = (($song->group_id - 1) * 7) + 1;
            $credits = ['vocal', 'rap', 'writing'];

            foreach ($credits as $offset => $credit) {
                $songCredits[] = [
                    'song_id' => $song->id,
                    'member_id' => $firstMemberId + (($song->id + $offset) % 7),
                    'credit_type' => $credit,
                    'is_featured' => $credit === 'writing',
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($songCredits, 1000) as $chunk) {
            DB::table('song_member')->insert($chunk);
        }
    }

    private function seedAwards(string $now): void
    {
        $awardNames = ['Golden Disc', 'Melon Stage', 'MAMA', 'Seoul Music', 'Asia Artist'];
        $categories = ['Song of the Year', 'Album Bonsang', 'Best Performance', 'Rookie Award', 'Global Artist'];
        $awards = [];

        for ($year = 2014; $year <= 2025; $year++) {
            foreach ($awardNames as $awardName) {
                foreach ($categories as $category) {
                    $awards[] = [
                        'name' => $awardName,
                        'organization' => $awardName.' Committee',
                        'category' => $category,
                        'year' => $year,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }
            }
        }

        DB::table('awards')->insert($awards);

        $groupAwards = [];
        foreach (DB::table('groups')->orderBy('id')->get() as $group) {
            for ($i = 0; $i < 6; $i++) {
                $awardId = (($group->id * 6 + $i) % count($awards)) + 1;
                $groupAwards[] = [
                    'group_id' => $group->id,
                    'award_id' => $awardId,
                    'nominated_work' => 'Track 1 / Era '.(($i % 15) + 1).' - '.$group->name,
                    'won' => $i % 3 !== 0,
                    'awarded_at' => Carbon::create(2016 + ($i % 8), 12, 1)->toDateString(),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('group_award')->insert($groupAwards);
    }

    private function seedToursAndConcerts(string $now): void
    {
        $cities = [
            ['city' => 'Seoul', 'country' => 'South Korea', 'venue' => 'KSPO Dome'],
            ['city' => 'Tokyo', 'country' => 'Japan', 'venue' => 'Tokyo Dome'],
            ['city' => 'Bangkok', 'country' => 'Thailand', 'venue' => 'Impact Arena'],
            ['city' => 'Los Angeles', 'country' => 'United States', 'venue' => 'Crypto.com Arena'],
            ['city' => 'Mexico City', 'country' => 'Mexico', 'venue' => 'Palacio de los Deportes'],
            ['city' => 'Paris', 'country' => 'France', 'venue' => 'Accor Arena'],
        ];

        $tours = [];
        foreach (DB::table('groups')->orderBy('id')->get() as $group) {
            for ($tourNumber = 1; $tourNumber <= 3; $tourNumber++) {
                $startedAt = Carbon::create(2018 + $tourNumber + ($group->id % 4), 4, 15);
                $tours[] = [
                    'group_id' => $group->id,
                    'name' => $group->name.' World Tour '.$tourNumber,
                    'started_at' => $startedAt->toDateString(),
                    'ended_at' => $startedAt->copy()->addMonths(4)->toDateString(),
                    'estimated_attendance' => 60000 + ($group->id * 2000) + ($tourNumber * 15000),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('tours')->insert($tours);

        $concerts = [];
        foreach (DB::table('tours')->orderBy('id')->get() as $tour) {
            foreach ($cities as $index => $city) {
                $attendance = 12000 + (($tour->id + $index) % 9) * 2500;
                $concerts[] = [
                    'tour_id' => $tour->id,
                    'venue' => $city['venue'],
                    'city' => $city['city'],
                    'country' => $city['country'],
                    'performed_at' => Carbon::parse($tour->started_at)->addWeeks($index * 2)->setTime(19, 30)->toDateTimeString(),
                    'attendance' => $attendance,
                    'sold_out' => $attendance >= 22000,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($concerts, 500) as $chunk) {
            DB::table('concerts')->insert($chunk);
        }

        $songsByGroup = DB::table('songs')
            ->select('id', 'group_id')
            ->orderBy('id')
            ->get()
            ->groupBy('group_id');

        $concertSongs = [];
        $toursById = DB::table('tours')->pluck('group_id', 'id');

        foreach (DB::table('concerts')->orderBy('id')->get(['id', 'tour_id']) as $concert) {
            $groupId = $toursById[$concert->tour_id];
            $availableSongs = $songsByGroup[$groupId]->values();
            $start = ($concert->id * 3) % ($availableSongs->count() - 10);

            for ($order = 1; $order <= 10; $order++) {
                $concertSongs[] = [
                    'concert_id' => $concert->id,
                    'song_id' => $availableSongs[$start + $order - 1]->id,
                    'set_order' => $order,
                    'is_encore' => $order > 8,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($concertSongs, 1000) as $chunk) {
            DB::table('concert_song')->insert($chunk);
        }
    }
}
