<?php

namespace App\Console\Commands;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * Imports pre-written blog posts from database/blog-queue/*.json as
 * "scheduled" posts (visible and editable in /admin/blogs). The existing
 * blog:publish-scheduled command then publishes each one at its publish time.
 *
 * Each queue file is imported once; its slug is remembered in
 * storage/app/blog-queue-imported.json, so a post deleted or edited in the
 * admin is never overwritten or re-created.
 */
class ImportBlogQueue extends Command
{
    protected $signature   = 'blog:import-queue {--dry : Show what would be imported}';
    protected $description = 'Import queued blog posts (database/blog-queue) as scheduled posts';

    public function handle(): int
    {
        $dir = database_path('blog-queue');
        if (! File::isDirectory($dir)) {
            return Command::SUCCESS;
        }

        $ledgerPath = storage_path('app/blog-queue-imported.json');
        $ledger = File::exists($ledgerPath) ? (json_decode(File::get($ledgerPath), true) ?: []) : [];
        $created = 0;

        foreach (File::glob($dir . '/*.json') as $file) {
            $post = json_decode(File::get($file), true);
            if (! is_array($post) || empty($post['slug']) || in_array($post['slug'], $ledger, true)) {
                continue;
            }

            if (Blog::where('slug', $post['slug'])->exists()) {
                $ledger[] = $post['slug'];
                continue;
            }

            $publishAt = Carbon::parse($post['publish_at'], 'UTC');

            if ($this->option('dry')) {
                $this->line("would import: {$post['slug']} @ {$publishAt}");
                continue;
            }

            $category = BlogCategory::firstOrCreate(
                ['slug' => Str::slug($post['category'] ?? 'Business')],
                ['name' => $post['category'] ?? 'Business']
            );

            Blog::create([
                'category_id'      => $category->id,
                'title'            => $post['title'],
                'slug'             => $post['slug'],
                'content'          => $post['content'],
                'excerpt'          => $post['excerpt'] ?? null,
                'featured_image'   => $post['featured_image'] ?? null,
                'meta_title'       => $post['meta_title'] ?? null,
                'meta_description' => $post['meta_description'] ?? null,
                'schema'           => $post['schema'] ?? null,
                'status'           => $publishAt->isPast() ? 'published' : 'scheduled',
                'published_at'     => $publishAt,
            ]);

            $ledger[] = $post['slug'];
            $created++;
        }

        if (! $this->option('dry')) {
            File::ensureDirectoryExists(dirname($ledgerPath));
            File::put($ledgerPath, json_encode(array_values(array_unique($ledger)), JSON_PRETTY_PRINT));
        }

        $this->info("Imported {$created} queued post(s).");

        return Command::SUCCESS;
    }
}
