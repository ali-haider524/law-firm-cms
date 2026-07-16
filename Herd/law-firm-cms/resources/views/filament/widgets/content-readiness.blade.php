<x-filament-widgets::widget>
    <section class="qlc-dashboard-panel" aria-labelledby="content-readiness-heading">
        <div class="qlc-dashboard-panel__header">
            <p class="qlc-dashboard-eyebrow">Publishing status</p>
            <h2 id="content-readiness-heading">Content readiness</h2>
            <p>See how much content is published and which items still need attention.</p>
        </div>

        <div class="qlc-dashboard-progress-grid">
            @foreach ($items as $item)
                <a class="qlc-dashboard-progress-card" href="{{ $item['url'] }}">
                    <span class="qlc-dashboard-progress-card__top">
                        <strong>{{ $item['label'] }}</strong>
                        <span>{{ $item['percentage'] }}%</span>
                    </span>
                    <span class="qlc-dashboard-progress-track" aria-label="{{ $item['percentage'] }} percent published">
                        <span style="width: {{ $item['percentage'] }}%"></span>
                    </span>
                    <span class="qlc-dashboard-progress-card__meta">
                        <span>{{ $item['published'] }} published</span>
                        <span>{{ $item['drafts'] }} drafts</span>
                        <span>{{ $item['total'] }} total</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>
</x-filament-widgets::widget>
