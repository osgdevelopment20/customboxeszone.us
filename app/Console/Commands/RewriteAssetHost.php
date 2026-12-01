<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * After AWS_URL points at the asset domain (e.g. a CloudFront distribution on
 * https://assets.customboxeszone.com), new links use it automatically. Links
 * already saved in content still name the bucket's amazonaws.com address; this
 * swaps them for the asset domain. Old links keep working either way.
 */
class RewriteAssetHost extends Command
{
    protected $signature = 'uploads:rewrite-asset-host
                            {--dry-run : Show what would change without saving}
                            {--from=* : Old base URL(s) to replace (default: this bucket\'s amazonaws.com addresses)}';

    protected $description = 'Replace saved amazonaws.com links in content with the AWS_URL asset domain';

    /** Columns that can hold full image URLs (missing tables/columns are skipped). */
    public const COLUMNS = MigrateUploadsToS3::CONTENT_COLUMNS + ['cart_order_items' => ['image']];

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $to = rtrim((string) config('filesystems.disks.s3.url'), '/');

        if ($to === '' || str_contains($to, 'amazonaws.com')) {
            $this->error('Set AWS_URL to the asset domain (e.g. https://assets.customboxeszone.com) and clear the config cache first.');

            return self::FAILURE;
        }

        $from = array_values(array_diff($this->oldBases(), [$to]));
        $this->info(($dryRun ? '[DRY RUN] ' : '') . "Replacing links to:\n  " . implode("\n  ", $from) . "\nwith {$to}");

        $rows = $links = 0;

        foreach (self::COLUMNS as $table => $columns) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    continue;
                }

                foreach (DB::table($table)->select('id', $column)->where($column, 'like', '%amazonaws.com%')->get() as $row) {
                    $count = 0;
                    $new = (string) $row->{$column};

                    foreach ($from as $old) {
                        // Plain and JSON-escaped ("https:\/\/...") forms; the trailing slash
                        // keeps "customboxeszone.us" from matching a longer bucket name.
                        $new = str_replace($old . '/', $to . '/', $new, $plain);
                        $new = str_replace(str_replace('/', '\\/', $old . '/'), str_replace('/', '\\/', $to . '/'), $new, $escaped);
                        $count += $plain + $escaped;
                    }

                    if ($count === 0) {
                        continue;
                    }

                    $rows++;
                    $links += $count;
                    $this->line('  ' . ($dryRun ? 'would update' : 'updated') . " {$count} link(s) in {$table}.{$column} #{$row->id}");

                    if (! $dryRun) {
                        DB::table($table)->where('id', $row->id)->update([$column => $new]);
                    }
                }
            }
        }

        if (! $dryRun && $rows > 0) {
            Cache::forget('sys_settings');
            clear_response_cache();
        }

        $this->info(($dryRun ? 'Would update' : 'Updated') . " {$links} link(s) in {$rows} row(s).");

        return self::SUCCESS;
    }

    /**
     * The addresses Amazon serves this bucket from, unless --from was given.
     */
    protected function oldBases(): array
    {
        if ($custom = array_filter((array) $this->option('from'))) {
            return array_map(fn ($url) => rtrim($url, '/'), $custom);
        }

        $bucket = config('filesystems.disks.s3.bucket');
        $region = config('filesystems.disks.s3.region');
        $bases = [];

        foreach (['https', 'http'] as $scheme) {
            $bases[] = "{$scheme}://s3.{$region}.amazonaws.com/{$bucket}";
            $bases[] = "{$scheme}://{$bucket}.s3.{$region}.amazonaws.com";
            $bases[] = "{$scheme}://s3.amazonaws.com/{$bucket}";
            $bases[] = "{$scheme}://{$bucket}.s3.amazonaws.com";
        }

        return $bases;
    }
}
