<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** 40 fixed links and 6 tags, the same on every run. */
class PairrunSeeder extends Seeder
{
    public function run(): void
    {
        $at = '2026-01-01 00:00:00';
        $row = fn (int $id, string $title, string $url, int $type) => [
            'id' => $id, 'title' => $title, 'url' => $url, 'type' => $type, 'pinned' => 1, 'order' => $id,
            'colour' => ['#161b1f', '#2a5d84', '#7a2e2e', '#2e7a4b'][$id % 4], 'user_id' => $type ? 0 : 1,
            'created_at' => $at, 'updated_at' => $at,
        ];
        DB::table('items')->insertOrIgnore($row(0, 'app.dashboard', '', 1));
        for ($tag = 1; $tag <= 6; $tag++) {
            DB::table('items')->insert($row(100 + $tag, "Group $tag", "group-$tag", 1));
        }
        for ($i = 1; $i <= 40; $i++) {
            DB::table('items')->insert($row(200 + $i, sprintf('Service %02d', $i), "http://service-$i.example/", 0));
            foreach ([0, 101 + $i % 6] as $tag) {
                DB::table('item_tag')->insert(['item_id' => 200 + $i, 'tag_id' => $tag, 'created_at' => $at, 'updated_at' => $at]);
            }
        }
    }
}
