<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Services\ServiceResource;
use App\Filament\Resources\SiteSettings\SiteSettingResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Filament\Resources\WebsitePopups\WebsitePopupResource;
use Filament\Widgets\Widget;

class DashboardQuickActions extends Widget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.dashboard-quick-actions';

    protected function getViewData(): array
    {
        return [
            'userName' => auth()->user()?->name ?? 'Administrator',
            'actions' => [
                [
                    'label' => 'Add service',
                    'description' => 'Create a new legal, tax or corporate service page.',
                    'url' => ServiceResource::getUrl('create'),
                    'icon' => 'heroicon-o-briefcase',
                    'tone' => 'gold',
                ],
                [
                    'label' => 'Review leads',
                    'description' => 'Open confidential enquiries and update their status.',
                    'url' => ContactMessageResource::getUrl('index'),
                    'icon' => 'heroicon-o-inbox-arrow-down',
                    'tone' => 'navy',
                ],
                [
                    'label' => 'Publish insight',
                    'description' => 'Add a legal update, guide or business advisory article.',
                    'url' => PostResource::getUrl('create'),
                    'icon' => 'heroicon-o-document-plus',
                    'tone' => 'blue',
                ],
                [
                    'label' => 'Update team',
                    'description' => 'Add or edit consultant profiles shown on the website.',
                    'url' => TeamMemberResource::getUrl('index'),
                    'icon' => 'heroicon-o-user-group',
                    'tone' => 'green',
                ],
                [
                    'label' => 'Website popups',
                    'description' => 'Publish scheduled legal updates, deadlines and announcements.',
                    'url' => WebsitePopupResource::getUrl('index'),
                    'icon' => 'heroicon-o-megaphone',
                    'tone' => 'gold',
                ],
                [
                    'label' => 'Website settings',
                    'description' => 'Manage logo, contact information, themes and page text.',
                    'url' => SiteSettingResource::getUrl('index'),
                    'icon' => 'heroicon-o-cog-6-tooth',
                    'tone' => 'slate',
                ],
                [
                    'label' => 'View website',
                    'description' => 'Open the public website in a new browser tab.',
                    'url' => route('home'),
                    'icon' => 'heroicon-o-arrow-top-right-on-square',
                    'tone' => 'purple',
                    'target' => '_blank',
                ],
            ],
        ];
    }
}
