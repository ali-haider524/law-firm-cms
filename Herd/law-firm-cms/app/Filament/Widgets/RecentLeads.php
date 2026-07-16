<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ContactMessages\ContactMessageResource;
use App\Models\ContactMessage;
use Filament\Widgets\Widget;

class RecentLeads extends Widget
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.recent-leads';

    protected function getViewData(): array
    {
        $leads = ContactMessage::query()
            ->latest()
            ->limit(6)
            ->get()
            ->map(fn (ContactMessage $lead): array => [
                'id' => $lead->id,
                'name' => $lead->name,
                'service' => $lead->service_interest ?: ($lead->subject ?: 'General enquiry'),
                'status' => $lead->status ?: 'new',
                'priority' => $lead->priority ?: 'normal',
                'isUnread' => $lead->read_at === null,
                'createdAt' => $lead->created_at?->diffForHumans() ?? 'Recently',
                'url' => ContactMessageResource::getUrl('edit', ['record' => $lead]),
            ]);

        return [
            'leads' => $leads,
            'allLeadsUrl' => ContactMessageResource::getUrl('index'),
        ];
    }
}
