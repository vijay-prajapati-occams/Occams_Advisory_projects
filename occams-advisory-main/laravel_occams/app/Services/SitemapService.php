<?php

namespace App\Services;

use App\Models\Author;
use App\Models\Blogposts;
use App\Models\Event;
use App\Models\Insight;
use App\Models\Podcast;
use App\Models\TeamGroup;
use Carbon\CarbonInterface;
use Illuminate\Routing\Route as LaravelRoute;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

class SitemapService
{
    /**
     * Routes that are public but should not be indexed.
     *
     * @var array<int, string>
     */
    protected array $excludedPaths = [
        '/sitemap.xml',
        '/admin/login',
        '/dashboard',
        '/login',
        '/register',
        '/forgot-password',
        '/confirm-password',
        '/change-password',
        '/profile',
        '/checklist',
        '/checklist-export',
        '/view-checklist-leads',
        '/new-blog',
        '/blog-demo',
        '/blog-form',
        '/about-us-demo',
        '/homepage-demo',
        '/service-demo-inter',
        '/download-demo',
        '/demopage',
        '/test_1',
        '/test-blog',
        '/erc-webinar_backup',
        '/podcast-details',
        '/podcast-new-list',
        '/thank-you',
        '/thank-you-2',
        '/insights',
        '/verify-email',
    ];

    /**
     * Routes starting with these prefixes are excluded from the sitemap.
     *
     * @var array<int, string>
     */
    protected array $excludedPrefixes = [
        '/admin',
        '/fetch-',
        '/api',
    ];

    public function generateXml(): string
    {
        $entries = [];

        $this->mergeEntries($entries, $this->getRouteEntries());
        $this->mergeEntries($entries, $this->getBlogEntries());
        $this->mergeEntries($entries, $this->getPodcastEntries());
        // $this->mergeEntries($entries, $this->getInsightEntries());
        $this->mergeEntries($entries, $this->getEventEntries());
        $this->mergeEntries($entries, $this->getAuthorEntries());
        $this->mergeEntries($entries, $this->getTeamGroupEntries());
        $this->mergeEntries($entries, $this->getDigitalMarketingEntries());

        ksort($entries);

        $xml = [
            '<?xml version="1.0" encoding="UTF-8"?>',
            '<urlset',
            '      xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"',
            '      xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"',
            '      xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9',
            '            http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">',
            '',
        ];

        foreach ($entries as $entry) {
            $xml[] = '<url>';
            $xml[] = '  <loc>' . htmlspecialchars($entry['loc'], ENT_XML1) . '</loc>';

            if (!empty($entry['lastmod'])) {
                $xml[] = '  <lastmod>' . $entry['lastmod'] . '</lastmod>';
            }

            $xml[] = '  <priority>' . number_format($entry['priority'], 2, '.', '') . '</priority>';
            $xml[] = '</url>';
        }

        $xml[] = '</urlset>';

        return implode("\n", $xml) . "\n";
    }

    /**
     * @param  array<string, array{loc:string,lastmod:?string,priority:float}>  $entries
     * @param  array<int, array{loc:string,lastmod:?string,priority:float}>  $newEntries
     */
    protected function mergeEntries(array &$entries, array $newEntries): void
    {
        foreach ($newEntries as $entry) {
            $loc = $entry['loc'];

            if (!isset($entries[$loc])) {
                $entries[$loc] = $entry;
                continue;
            }

            $entries[$loc]['priority'] = max($entries[$loc]['priority'], $entry['priority']);
            $entries[$loc]['lastmod'] = $this->latestLastmod(
                $entries[$loc]['lastmod'],
                $entry['lastmod']
            );
        }
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getRouteEntries(): array
    {
        $entries = [];

        foreach (Route::getRoutes() as $route) {
            if (!$this->shouldIndexRoute($route)) {
                continue;
            }

            $path = $this->normalizePath($route->uri());
            $entries[] = [
                'loc' => $this->absoluteUrl($path),
                'lastmod' => null,
                'priority' => $this->priorityForPath($path),
            ];
        }

        return $entries;
    }

    protected function shouldIndexRoute(LaravelRoute $route): bool
    {
        if (!in_array('GET', $route->methods(), true)) {
            return false;
        }

        $path = $this->normalizePath($route->uri());

        if (Str::contains($path, ['{', '/load-more', '/posts/year', '/like'])) {
            return false;
        }

        if (in_array($path, $this->excludedPaths, true)) {
            return false;
        }

        foreach ($this->excludedPrefixes as $prefix) {
            if (Str::startsWith($path, $prefix)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getBlogEntries(): array
    {
        return $this->getModelEntries(
            Blogposts::class,
            '/blog/',
            0.80,
            fn ($query) => $query->where('active', 1),
        );
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getPodcastEntries(): array
    {
        return $this->getModelEntries(
            Podcast::class,
            '/podcasts/',
            0.64,
            fn ($query) => $query->where('active', 1),
        );
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getInsightEntries(): array
    {
        return $this->getModelEntries(
            Insight::class,
            '/insights/',
            0.64,
            fn ($query) => $query->where('active', 1),
        );
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getEventEntries(): array
    {
        return $this->getModelEntries(
            Event::class,
            '/events/',
            0.64,
            fn ($query) => $query->where('active', 1),
        );
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getAuthorEntries(): array
    {
        return $this->getModelEntries(
            Author::class,
            '/teams/',
            0.64,
            fn ($query) => $query->where('active', 1),
        );
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getTeamGroupEntries(): array
    {
        return $this->getModelEntries(
            TeamGroup::class,
            '/our-team/',
            0.64,
            fn ($query) => $query->where('active', 1),
        );
    }

    /**
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modelClass
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getModelEntries(string $modelClass, string $basePath, float $priority, callable $scope): array
    {
        try {
            $models = $scope(
                $modelClass::query()->select(['slug', 'updated_at'])
            )->whereNotNull('slug')->get();
        } catch (\Throwable) {
            return [];
        }

        return $models
            ->filter(fn ($model) => filled($model->slug))
            ->map(function ($model) use ($basePath, $priority) {
                return [
                    'loc' => $this->absoluteUrl($basePath . ltrim($model->slug, '/')),
                    'lastmod' => $this->formatLastmod($model->updated_at),
                    'priority' => $priority,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{loc:string,lastmod:?string,priority:float}>
     */
    protected function getDigitalMarketingEntries(): array
    {
        $directory = $this->resolveDigitalMarketingDirectory();

        if ($directory === null) {
            return [];
        }

        $entries = [];
        $excludedFiles = [
            'generate-digital-sitemap.php',
            'tag_manager.php',
        ];

        foreach (File::files($directory) as $file) {
            if ($file->getExtension() !== 'php') {
                continue;
            }

            if (in_array($file->getFilename(), $excludedFiles, true)) {
                continue;
            }

            $name = $file->getBasename('.php');
            $path = $name === 'index'
                ? '/digital-marketing-agency/'
                : '/digital-marketing-agency/' . $name;

            $entries[] = [
                'loc' => $this->absoluteUrl($path),
                'lastmod' => $this->formatTimestamp($file->getMTime()),
                'priority' => $name === 'index' ? 0.80 : 0.64,
            ];
        }

        return $entries;
    }

    protected function resolveDigitalMarketingDirectory(): ?string
    {
        $candidates = [
            public_path('digital-marketing-agency'),
            base_path('../public_html/digital-marketing-agency'),
        ];

        foreach ($candidates as $directory) {
            if (File::isDirectory($directory)) {
                return $directory;
            }
        }

        return null;
    }

    protected function normalizePath(string $uri): string
    {
        $uri = trim($uri);

        if ($uri === '' || $uri === '/') {
            return '/';
        }

        return '/' . trim($uri, '/ ');
    }

    protected function absoluteUrl(string $path): string
    {
        $baseUrl = rtrim(config('app.url', 'https://www.occamsadvisory.com'), '/');

        return $path === '/'
            ? $baseUrl . '/'
            : $baseUrl . '/' . ltrim($path, '/');
    }

    protected function priorityForPath(string $path): float
    {
        if ($path === '/') {
            return 1.00;
        }

        $depth = count(array_filter(explode('/', trim($path, '/'))));

        return match (true) {
            $depth <= 1 => 0.80,
            $depth === 2 => 0.64,
            default => 0.50,
        };
    }

    protected function latestLastmod(?string $first, ?string $second): ?string
    {
        if (!$first) {
            return $second;
        }

        if (!$second) {
            return $first;
        }

        return strtotime($second) > strtotime($first) ? $second : $first;
    }

    protected function formatLastmod(mixed $value): ?string
    {
        if (!$value instanceof CarbonInterface) {
            return null;
        }

        return $value->copy()->utc()->toAtomString();
    }

    protected function formatTimestamp(int $timestamp): string
    {
        return now()->setTimestamp($timestamp)->utc()->toAtomString();
    }
}
