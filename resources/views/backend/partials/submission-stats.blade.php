{{--
    Submission counts for the dashboard home.

    $stats — App\Support\DashboardStats::for() output
    $range — the App\Support\ReportRange being shown
--}}
@php
    $presets = ['today' => 'Today', 'yesterday' => 'Yesterday', '7d' => 'Last 7 days'];
    $comparison = [
        'today' => 'vs yesterday by this time',
        'yesterday' => 'vs the day before',
        '7d' => 'vs the 7 days before, to this time',
    ][$range->key] ?? ('vs previous ' . $range->dayCount() . ' ' . \Illuminate\Support\Str::plural('day', $range->dayCount()) . ($range->isRunning() ? ', to this time' : ''));
@endphp

<div class="card">
    <div class="card-body">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-3">
            <div class="flex-grow-1">
                <h5 class="card-title mb-1">Submissions</h5>
                <p class="text-muted mb-0">{{ $range->label() }}</p>
            </div>

            <div class="btn-group" role="group" aria-label="Date range">
                @foreach ($presets as $key => $label)
                    <a href="{{ route('dashboard.home', ['range' => $key]) }}"
                       class="btn btn-sm {{ $range->key === $key ? 'btn-primary' : 'btn-soft-primary' }}"
                       @if ($range->key === $key) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('dashboard.home') }}" class="d-flex flex-wrap align-items-end gap-2">
                <input type="hidden" name="range" value="custom">
                <div>
                    <label for="stats-from" class="form-label small text-muted mb-1">From</label>
                    <input type="date" id="stats-from" name="from" class="form-control form-control-sm" required
                           value="{{ $range->key === 'custom' ? $range->start->toDateString() : '' }}"
                           max="{{ now(\App\Support\ReportRange::timezone())->toDateString() }}">
                </div>
                <div>
                    <label for="stats-to" class="form-label small text-muted mb-1">To</label>
                    <input type="date" id="stats-to" name="to" class="form-control form-control-sm" required
                           value="{{ $range->key === 'custom' ? $range->end->toDateString() : '' }}"
                           max="{{ now(\App\Support\ReportRange::timezone())->toDateString() }}">
                </div>
                <button type="submit" class="btn btn-sm {{ $range->key === 'custom' ? 'btn-primary' : 'btn-soft-primary' }}">Show</button>
            </form>
        </div>
    </div>
</div>

<div class="row">
    @foreach ($stats as $card)
        @php
            $diff = $card['count'] - $card['previous'];
        @endphp
        <div class="col-xl-4 col-md-6">
            <a href="{{ $card['url'] }}" class="card card-animate text-reset d-block" aria-label="Open {{ $card['label'] }} for {{ $range->label() }}">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <p class="flex-grow-1 text-uppercase fw-medium text-muted text-truncate mb-0">{{ $card['label'] }}</p>
                        <span class="fs-13 {{ $diff > 0 ? 'text-success' : ($diff < 0 ? 'text-danger' : 'text-muted') }}">
                            @if ($diff > 0)
                                <i class="ri-arrow-right-up-line align-middle"></i> +{{ $diff }}
                            @elseif ($diff < 0)
                                <i class="ri-arrow-right-down-line align-middle"></i> {{ $diff }}
                            @else
                                No change
                            @endif
                        </span>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-2">{{ number_format($card['count']) }}</h4>
                            <span class="text-muted small">{{ $comparison }} ({{ number_format($card['previous']) }})</span>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-soft-primary rounded fs-3">
                                <i class="{{ $card['icon'] }} text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>
