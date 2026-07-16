<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CaseStudies\CaseStudyResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Models\CaseStudy;
use App\Models\Post;
use App\Models\Service;
use Filament\Widgets\Widget;

class ContentReadiness extends Widget
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.content-readiness';

    protected function getViewData(): array
    {
        return [
            'items' => [
                $this->buildItem(
                    label: 'Services',
                    total: Service::query()->count(),
                    published: Service::query()->where('status', 'published')->count(),
                    url: ServiceResource::getUrl('index'),
                ),
                $this->buildItem(
                    label: 'Blog posts',
                    total: Post::query()->count(),
                    published: Post::query()->where('status', 'published')->count(),
                    url: PostResource::getUrl('index'),
                ),
                $this->buildItem(
                    label: 'Case studies',
                    total: CaseStudy::query()->count(),
                    published: CaseStudy::query()->where('status', 'published')->count(),
                    url: CaseStudyResource::getUrl('index'),
                ),
            ],
        ];
    }

    private function buildItem(string $label, int $total, int $published, string $url): array
    {
        $percentage = $total > 0 ? (int) round(($published / $total) * 100) : 0;

        return [
            'label' => $label,
            'total' => $total,
            'published' => $published,
            'drafts' => max(0, $total - $published),
            'percentage' => min(100, max(0, $percentage)),
            'url' => $url,
        ];
    }
}
