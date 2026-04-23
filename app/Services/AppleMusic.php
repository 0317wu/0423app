<?php

namespace App\Services;

class AppleMusic
{
    public function findPodcast(string $id): array
    {
        // 讓不同 id 看起來真的不一樣（你可自行加更多）
        $samples = [
            '456' => [
                'title' => 'Sample Podcast',
                'author' => 'Apple Music',
                'tags' => ['Tech', 'Design', 'Product'],
            ],
            '100' => [
                'title' => 'Campus Life Radio',
                'author' => 'NKUST Studio',
                'tags' => ['Campus', 'Life', 'Talk'],
            ],
            '88' => [
                'title' => 'Business Growth Notes',
                'author' => 'Smart Commerce Lab',
                'tags' => ['Business', 'Marketing', 'Strategy'],
            ],
        ];

        $base = $samples[$id] ?? [
            'title' => "Podcast #{$id}",
            'author' => 'Apple Music',
            'tags' => ['General'],
        ];

        return [
            'id' => $id,
            'title' => $base['title'],
            'author' => $base['author'],
            'description' => '這是一個示範 Podcast，資料由 AppleMusic 服務類別模擬回傳（依賴注入）。',
            'cover' => "https://picsum.photos/seed/podcast-{$id}/560/560",
            'tags' => $base['tags'],
            'episodes' => [
                ['title' => 'Episode 1：Intro', 'duration' => '30:00', 'published_at' => '2026-04-01'],
                ['title' => 'Episode 2：Deep Dive', 'duration' => '25:00', 'published_at' => '2026-04-03'],
                ['title' => 'Episode 3：Q&A', 'duration' => '18:20', 'published_at' => '2026-04-05'],
            ],
        ];
    }

    public function listPodcasts(): array
    {
        // 列表頁用（給你 6 筆可點）
        $ids = ['456', '100', '88', '77', '66', '55'];

        return array_map(fn ($id) => $this->findPodcast($id), $ids);
    }
}