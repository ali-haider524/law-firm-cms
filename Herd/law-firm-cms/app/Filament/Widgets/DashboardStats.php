<?php

namespace App\Filament\Widgets;

use App\Models\CaseStudy;
use App\Models\ContactMessage;
use App\Models\Post;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\TeamMember;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = null;

    protected ?string $heading = 'Business overview';

    protected ?string $description = 'A live summary of website content and client enquiries.';

    protected function getStats(): array
    {
        $totalServices = Service::query()->count();
        $publishedServices = Service::query()->where('status', 'published')->count();
        $draftServices = Service::query()->where('status', 'draft')->count();

        $newLeads = ContactMessage::query()->where('status', 'new')->count();
        $unreadLeads = ContactMessage::query()->whereNull('read_at')->count();
        $highPriorityLeads = ContactMessage::query()
            ->whereIn('priority', ['high', 'urgent'])
            ->whereNotIn('status', ['converted', 'closed'])
            ->count();

        $totalPosts = Post::query()->count();
        $publishedPosts = Post::query()->where('status', 'published')->count();

        $activeTeamMembers = TeamMember::query()->where('is_active', true)->count();
        $totalTeamMembers = TeamMember::query()->count();

        $totalCaseStudies = CaseStudy::query()->count();
        $publishedCaseStudies = CaseStudy::query()->where('status', 'published')->count();

        $settingsCount = SiteSetting::query()->count();

        return [
            Stat::make('Services', $totalServices)
                ->description("{$publishedServices} published · {$draftServices} drafts")
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('New leads', $newLeads)
                ->description("{$unreadLeads} unread · {$highPriorityLeads} high priority")
                ->descriptionIcon('heroicon-m-inbox-arrow-down')
                ->color($highPriorityLeads > 0 ? 'danger' : 'success'),

            Stat::make('Blog posts', $totalPosts)
                ->description("{$publishedPosts} published")
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),

            Stat::make('Team members', $activeTeamMembers)
                ->description("{$activeTeamMembers} active of {$totalTeamMembers}")
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Case studies', $totalCaseStudies)
                ->description("{$publishedCaseStudies} published")
                ->descriptionIcon('heroicon-m-folder-open')
                ->color('warning'),

            Stat::make('Site settings', $settingsCount)
                ->description('Branding, contact and website content')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('gray'),
        ];
    }
}
