<?php

namespace App\Console\Commands;

use App\Models\InstagramPost;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SyncInstagram extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'instagram:sync';

    /**
     * The description of the console command.
     */
    protected $description = 'Sync latest 12 posts from Instagram Graph API and cache them in database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting Instagram feed sync...');

        // Retrieve credentials from Setting DB or falls back to config
        $accessToken = Setting::get('instagram_access_token') ?: config('services.instagram.access_token');
        $userId = Setting::get('instagram_user_id') ?: config('services.instagram.user_id');

        if (empty($accessToken) || empty($userId)) {
            $this->warn('Instagram API credentials not fully configured. Seeding high-quality placeholder posts...');
            $this->seedMockFeed();
            return self::SUCCESS;
        }

        try {
            $response = Http::get("https://graph.instagram.com/{$userId}/media", [
                'fields' => 'id,caption,media_type,media_url,permalink,timestamp',
                'access_token' => $accessToken,
                'limit' => 24, // fetch extra to ensure we get 12 images
            ]);

            if ($response->failed()) {
                $errorMsg = $response->json()['error']['message'] ?? 'Unknown API error';
                throw new \Exception("Instagram API request failed: {$errorMsg}");
            }

            $data = $response->json()['data'] ?? [];
            
            if (empty($data)) {
                $this->warn('No media posts found in Instagram account.');
                return self::SUCCESS;
            }

            $syncedCount = 0;

            foreach ($data as $item) {
                if ($syncedCount >= 12) {
                    break;
                }

                // Filter for image-based media types
                if (in_array($item['media_type'], ['IMAGE', 'CAROUSEL_ALBUM'])) {
                    InstagramPost::updateOrCreate(
                        ['instagram_id' => $item['id']],
                        [
                            'caption' => $item['caption'] ?? null,
                            'media_type' => $item['media_type'],
                            'media_url' => $item['media_url'],
                            'permalink' => $item['permalink'] ?? 'https://instagram.com/hkcartrimming',
                            'timestamp' => Carbon::parse($item['timestamp']),
                        ]
                    );
                    $syncedCount++;
                }
            }

            // Cleanup old posts beyond the latest 20 to keep DB clean
            $keepIds = InstagramPost::orderBy('timestamp', 'desc')->limit(20)->pluck('id');
            InstagramPost::whereNotIn('id', $keepIds)->delete();

            $this->info("Successfully synced {$syncedCount} Instagram posts.");
            Log::info("Instagram feed synced successfully: {$syncedCount} posts.");

        } catch (\Exception $e) {
            $this->error('Failed to sync Instagram: ' . $e->getMessage());
            Log::error('Instagram sync failed: ' . $e->getMessage());
            
            // If the sync failed, make sure we have at least the mock data seeded so the layout doesn't look empty
            if (InstagramPost::count() === 0) {
                $this->info('Seeding fallback mock posts due to API connection failure...');
                $this->seedMockFeed();
            }
            
            return self::FAILURE;
        }

        return self::SUCCESS;
    }

    /**
     * Seed high-quality fallback posts representing trimming work.
     */
    private function seedMockFeed(): void
    {
        $mockPosts = [
            [
                'instagram_id' => 'mock_post_1',
                'caption' => 'Custom leather seat repair with luxury double gold stitching. Restoration work completed for a classic BMW E46. We Trim It. You Love It. #carupholstery #hkcartrimming',
                'media_type' => 'IMAGE',
                'media_url' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?q=80&w=600&auto=format&fit=crop',
                'permalink' => Setting::get('instagram_url', 'https://instagram.com/hkcartrimming'),
                'timestamp' => now()->subHours(4),
            ],
            [
                'instagram_id' => 'mock_post_2',
                'caption' => 'Steering wheel wrapped in original Italian Alcantara with matching gold contrast thread. Feels and looks premium. Done for a client in Melbourne. #customtrimming #upholstery',
                'media_type' => 'IMAGE',
                'media_url' => 'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?q=80&w=600&auto=format&fit=crop',
                'permalink' => Setting::get('instagram_url', 'https://instagram.com/hkcartrimming'),
                'timestamp' => now()->subDays(1),
            ],
            [
                'instagram_id' => 'mock_post_3',
                'caption' => 'Full leather seat restoration. Renewed standard leather to premium Nappa leather. Complete transformation. #leatherupholstery #autotrimming',
                'media_type' => 'IMAGE',
                'media_url' => 'https://images.unsplash.com/photo-1549399542-7e3f8b79c341?q=80&w=600&auto=format&fit=crop',
                'permalink' => Setting::get('instagram_url', 'https://instagram.com/hkcartrimming'),
                'timestamp' => now()->subDays(2),
            ],
            [
                'instagram_id' => 'mock_post_4',
                'caption' => 'Dashboard leather wrapping with detailed contrast stitching. Luxury cabin environment at its finest. #hkcartrimming #autorestoration',
                'media_type' => 'IMAGE',
                'media_url' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?q=80&w=600&auto=format&fit=crop',
                'permalink' => Setting::get('instagram_url', 'https://instagram.com/hkcartrimming'),
                'timestamp' => now()->subDays(3),
            ],
        ];

        foreach ($mockPosts as $post) {
            InstagramPost::updateOrCreate(
                ['instagram_id' => $post['instagram_id']],
                $post
            );
        }

        $this->info('Mock posts seeded successfully.');
    }
}
