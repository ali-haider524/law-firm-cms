<x-filament-widgets::widget>
    <section class="qlc-dashboard-panel" aria-labelledby="recent-leads-heading">
        <div class="qlc-dashboard-panel__header qlc-dashboard-panel__header--row">
            <div>
                <p class="qlc-dashboard-eyebrow">Client enquiries</p>
                <h2 id="recent-leads-heading">Recent confidential leads</h2>
                <p>Open a lead to review the enquiry, priority and private follow-up notes.</p>
            </div>
            <a class="qlc-dashboard-text-link" href="{{ $allLeadsUrl }}">View all leads →</a>
        </div>

        @if ($leads->isEmpty())
            <div class="qlc-dashboard-empty">
                <x-filament::icon icon="heroicon-o-inbox" />
                <strong>No enquiries yet</strong>
                <span>New website enquiries will appear here automatically.</span>
            </div>
        @else
            <div class="qlc-dashboard-leads" role="list">
                @foreach ($leads as $lead)
                    <a class="qlc-dashboard-lead" href="{{ $lead['url'] }}" role="listitem">
                        <span class="qlc-dashboard-lead__identity">
                            <span class="qlc-dashboard-avatar" aria-hidden="true">{{ strtoupper(mb_substr($lead['name'], 0, 1)) }}</span>
                            <span>
                                <strong>
                                    {{ $lead['name'] }}
                                    @if ($lead['isUnread'])
                                        <span class="qlc-dashboard-unread-dot" title="Unread lead"></span>
                                    @endif
                                </strong>
                                <small>{{ $lead['service'] }}</small>
                            </span>
                        </span>
                        <span class="qlc-dashboard-lead__meta">
                            <span class="qlc-dashboard-badge qlc-dashboard-badge--priority-{{ $lead['priority'] }}">{{ ucfirst($lead['priority']) }}</span>
                            <span class="qlc-dashboard-badge qlc-dashboard-badge--status-{{ str_replace(['_', ' '], '-', $lead['status']) }}">{{ ucfirst(str_replace('_', ' ', $lead['status'])) }}</span>
                            <time>{{ $lead['createdAt'] }}</time>
                        </span>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</x-filament-widgets::widget>
