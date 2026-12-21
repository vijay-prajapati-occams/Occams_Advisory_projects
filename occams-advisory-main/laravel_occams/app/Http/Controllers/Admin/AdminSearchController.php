<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Author;
use App\Models\BlogAuthors;
use App\Models\BlogpostCategory;
use App\Models\Blogposts;
use App\Models\Event;
use App\Models\EventCategory;
use App\Models\Insight;
use App\Models\InsightCategory;
use App\Models\Lead;
use App\Models\Podcast;
use App\Models\PodcastCategory;
use App\Models\TeamGroup;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = trim((string) $request->input('q', ''));

        if ($query === '') {
            return response()->json(['results' => []]);
        }

        $results = collect()
            ->merge($this->mapResults(
                Lead::query()
                    ->where('email', 'like', "%{$query}%")
                    ->orWhere('name', 'like', "%{$query}%")
                    ->orWhere('phone', 'like', "%{$query}%")
                    ->latest()
                    ->limit(4)
                    ->get(),
                'Leads',
                fn (Lead $lead) => route('admin.leads.show', $lead),
                'fa-bullseye',
                fn (Lead $lead) => $lead->name ?: $lead->email,
                fn (Lead $lead) => collect([$lead->email, $lead->phone, $lead->form_name])->filter()->implode(' • ')
            ))
            ->merge($this->mapResults(
                Admin::query()
                    ->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->orderBy('name')
                    ->limit(4)
                    ->get(),
                'Admin Users',
                fn () => route('admin.admin-users.create'),
                'fa-user-shield',
                fn (Admin $admin) => $admin->name,
                fn (Admin $admin) => $admin->email
            ))
            ->merge($this->mapResults(
                User::query()
                    ->where('name', 'like', "%{$query}%")
                    ->orWhere('email', 'like', "%{$query}%")
                    ->latest()
                    ->limit(4)
                    ->get(),
                'Users',
                fn () => route('admin.users.index', ['search' => $query]),
                'fa-users',
                fn (User $user) => $user->name,
                fn (User $user) => $user->email
            ))
            ->merge($this->mapResults(
                Podcast::query()->where('name', 'like', "%{$query}%")->latest()->limit(4)->get(),
                'Podcasts',
                fn (Podcast $podcast) => route('admin.podcasts.edit', $podcast),
                'fa-podcast',
                fn (Podcast $podcast) => $podcast->name,
                fn (Podcast $podcast) => $podcast->slug ?? 'Podcast record'
            ))
            ->merge($this->mapResults(
                PodcastCategory::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Podcast Categories',
                fn (PodcastCategory $category) => route('admin.podcast-categories.edit', $category),
                'fa-folder-tree',
                fn (PodcastCategory $category) => $category->name,
                fn (PodcastCategory $category) => 'Sequence ' . ($category->sequence ?? 0)
            ))
            ->merge($this->mapResults(
                Insight::query()->where('name', 'like', "%{$query}%")->latest()->limit(4)->get(),
                'Insights',
                fn (Insight $insight) => route('admin.insights.edit', $insight),
                'fa-lightbulb',
                fn (Insight $insight) => $insight->name,
                fn (Insight $insight) => $insight->slug ?? 'Insight record'
            ))
            ->merge($this->mapResults(
                InsightCategory::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Insight Categories',
                fn (InsightCategory $category) => route('admin.insight-categories.edit', $category),
                'fa-layer-group',
                fn (InsightCategory $category) => $category->name,
                fn (InsightCategory $category) => 'Sequence ' . ($category->sequence ?? 0)
            ))
            ->merge($this->mapResults(
                Event::query()
                    ->where('event_name', 'like', "%{$query}%")
                    ->orWhere('slug', 'like', "%{$query}%")
                    ->latest()
                    ->limit(4)
                    ->get(),
                'Events',
                fn (Event $event) => route('admin.events.edit', $event),
                'fa-calendar-days',
                fn (Event $event) => $event->event_name,
                fn (Event $event) => collect([$event->location, $event->slug])->filter()->implode(' • ')
            ))
            ->merge($this->mapResults(
                EventCategory::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Event Categories',
                fn (EventCategory $category) => route('admin.event-categories.edit', $category),
                'fa-calendar-check',
                fn (EventCategory $category) => $category->name,
                fn (EventCategory $category) => 'Sequence ' . ($category->sequence ?? 0)
            ))
            ->merge($this->mapResults(
                Blogposts::query()->where('name', 'like', "%{$query}%")->latest()->limit(4)->get(),
                'Blog Posts',
                fn (Blogposts $post) => route('admin.blogpost.edit', $post),
                'fa-newspaper',
                fn (Blogposts $post) => $post->name,
                fn (Blogposts $post) => $post->slug ?? 'Blog post'
            ))
            ->merge($this->mapResults(
                BlogpostCategory::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Blog Categories',
                fn (BlogpostCategory $category) => route('admin.blogpost-categories.edit', $category),
                'fa-folder-open',
                fn (BlogpostCategory $category) => $category->name,
                fn (BlogpostCategory $category) => 'Sequence ' . ($category->sequence ?? 0)
            ))
            ->merge($this->mapResults(
                BlogAuthors::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Blog Authors',
                fn (BlogAuthors $author) => route('admin.blog-author.edit', $author),
                'fa-feather',
                fn (BlogAuthors $author) => $author->name,
                fn (BlogAuthors $author) => ucfirst((string) ($author->status ?? 'Unknown'))
            ))
            ->merge($this->mapResults(
                Author::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Authors',
                fn (Author $author) => route('admin.authors.edit', $author),
                'fa-user-pen',
                fn (Author $author) => $author->name,
                fn (Author $author) => $author->designation ?? 'Author profile'
            ))
            ->merge($this->mapResults(
                TeamGroup::query()->where('name', 'like', "%{$query}%")->orderBy('name')->limit(4)->get(),
                'Author Groups',
                fn (TeamGroup $group) => route('admin.team-groups.edit', $group),
                'fa-users-gear',
                fn (TeamGroup $group) => $group->name,
                fn (TeamGroup $group) => 'Sequence ' . ($group->sequence ?? 0)
            ))
            ->take(24)
            ->values();

        return response()->json([
            'results' => $results,
        ]);
    }

    protected function mapResults($items, string $group, callable $url, string $icon, callable $title, callable $meta)
    {
        return collect($items)->map(function ($item) use ($group, $url, $icon, $title, $meta) {
            return [
                'group' => $group,
                'title' => $title($item),
                'meta' => $meta($item),
                'url' => $url($item),
                'icon' => $icon,
            ];
        });
    }
}
