<x-filament-widgets::widget>
    <section class="qlc-dashboard-panel qlc-dashboard-welcome" aria-labelledby="quick-actions-heading">
        <div class="qlc-dashboard-panel__header">
            <div>
                <p class="qlc-dashboard-eyebrow">Quick Legal Corporation</p>
                <h2 id="quick-actions-heading">Welcome back, {{ $userName }}</h2>
                <p>Manage the website, publish content and respond to client enquiries from one place.</p>
            </div>
        </div>

        <div class="qlc-dashboard-actions">
            @foreach ($actions as $action)
                <a
                    class="qlc-dashboard-action qlc-dashboard-action--{{ $action['tone'] }}"
                    href="{{ $action['url'] }}"
                    @if (($action['target'] ?? null) === '_blank') target="_blank" rel="noopener noreferrer" @endif
                >
                    <span class="qlc-dashboard-action__icon" aria-hidden="true">
                        <x-filament::icon :icon="$action['icon']" />
                    </span>
                    <span class="qlc-dashboard-action__copy">
                        <strong>{{ $action['label'] }}</strong>
                        <small>{{ $action['description'] }}</small>
                    </span>
                    <span class="qlc-dashboard-action__arrow" aria-hidden="true">→</span>
                </a>
            @endforeach
        </div>
    </section>
</x-filament-widgets::widget>
