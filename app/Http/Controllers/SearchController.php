<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Models\Post;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $query = $this->normalizeQuery($request->query('q'));

        $results = collect();
        $hasSearched = mb_strlen($query) >= 2;

        if ($hasSearched) {
            $like = '%' . $this->escapeLike($query) . '%';

            $services = Service::query()
                ->published()
                ->with('category')
                ->where(function (Builder $builder) use ($like): void {
                    $builder->where('title', 'like', $like)
                        ->orWhere('short_description', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('requirements', 'like', $like)
                        ->orWhere('process_steps', 'like', $like);
                })
                ->ordered()
                ->limit(12)
                ->get()
                ->map(fn (Service $service): array => [
                    'type' => 'Service',
                    'title' => $service->title,
                    'excerpt' => $service->short_description ?: 'Open complete CMS-controlled service details.',
                    'label' => $service->category?->name ?? 'Service',
                    'url' => route('services.show', $service->slug),
                ]);

            $categories = ServiceCategory::query()
                ->active()
                ->where(function (Builder $builder) use ($like): void {
                    $builder->where('name', 'like', $like)
                        ->orWhere('description', 'like', $like);
                })
                ->ordered()
                ->limit(6)
                ->get()
                ->map(fn (ServiceCategory $category): array => [
                    'type' => 'Category',
                    'title' => $category->name,
                    'excerpt' => $category->description ?: 'Browse published services in this practice area.',
                    'label' => 'Practice Area',
                    'url' => route('services.category', $category->slug),
                ]);

            $posts = Post::query()
                ->published()
                ->with('category')
                ->where(function (Builder $builder) use ($like): void {
                    $builder->where('title', 'like', $like)
                        ->orWhere('excerpt', 'like', $like)
                        ->orWhere('content', 'like', $like);
                })
                ->latest('published_at')
                ->limit(6)
                ->get()
                ->map(fn (Post $post): array => [
                    'type' => 'Insight',
                    'title' => $post->title,
                    'excerpt' => $post->excerpt ?: 'Read this legal and compliance insight.',
                    'label' => $post->category?->name ?? 'Blog',
                    'url' => route('blog.show', $post->slug),
                ]);

            $caseStudies = CaseStudy::query()
                ->published()
                ->with('service')
                ->where(function (Builder $builder) use ($like): void {
                    $builder->where('title', 'like', $like)
                        ->orWhere('summary', 'like', $like)
                        ->orWhere('content', 'like', $like)
                        ->orWhere('outcome', 'like', $like);
                })
                ->ordered()
                ->limit(6)
                ->get()
                ->map(fn (CaseStudy $caseStudy): array => [
                    'type' => 'Case Study',
                    'title' => $caseStudy->title,
                    'excerpt' => $caseStudy->summary ?: 'Open this anonymized success highlight.',
                    'label' => $caseStudy->service?->title ?? 'Case Study',
                    'url' => route('case-studies.show', $caseStudy->slug),
                ]);

            $results = $services
                ->concat($categories)
                ->concat($posts)
                ->concat($caseStudies)
                ->take(30)
                ->values();
        }

        return view('search.index', [
            'settings' => SiteSetting::publicSettings(),
            'query' => $query,
            'hasSearched' => $hasSearched,
            'results' => $results,
        ]);
    }

    private function normalizeQuery(mixed $value): string
    {
        $query = trim((string) $value);
        $query = preg_replace('/\s+/', ' ', $query) ?: '';
        $query = preg_replace('/[^\pL\pN\s\-\.\/&]+/u', '', $query) ?: '';

        return mb_substr(trim($query), 0, 80);
    }

    private function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }
}
