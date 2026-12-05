<?php

namespace App\Console\Commands;

use App\Models\Blog;
use Illuminate\Console\Command;

class PublishScheduledBlogs extends Command
{
    protected $signature = 'blogs:publish-scheduled';

    protected $description = 'Publish blog posts that have reached their scheduled publish date/time';

    public function handle(): int
    {
        // Iterate and update each model so Eloquent observers run
        // (cache + sitemap invalidation), unlike a mass update.
        $count = 0;
        Blog::where('status', 'draft')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->get()
            ->each(function ($blog) use (&$count) {
                $blog->update([
                    'status' => 'published',
                    'published_at' => now(),
                    'scheduled_at' => null,
                ]);
                $count++;
            });
        if ($count > 0) {
            $this->info("Published {$count} scheduled blog post(s).");
        }
        return self::SUCCESS;
    }
}
