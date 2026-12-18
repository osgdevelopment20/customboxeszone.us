{{--
    Tabbed tables of the submissions behind the dashboard cards.

    $stats — App\Support\DashboardStats::for() output (each card has `rows`)
    $range — the App\Support\ReportRange being shown
--}}
@php
    $tz = \App\Support\ReportRange::timezone();
    // Times only for a single day; include the date for longer ranges.
    $timeFormat = $range->dayCount() === 1 ? 'g:i a' : 'M j, g:i a';
    $statusClasses = [
        'pending' => 'bg-warning-subtle text-warning',
        'contacted' => 'bg-info-subtle text-info',
        'completed' => 'bg-success-subtle text-success',
        'cancelled' => 'bg-danger-subtle text-danger',
    ];
@endphp

<div class="card">
    <div class="card-header pb-0 border-bottom-0">
        <h5 class="card-title mb-3">Submissions · {{ $range->label() }}</h5>
        <ul class="nav nav-tabs-custom border-bottom-0" role="tablist">
            @foreach ($stats as $card)
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link {{ $loop->first ? 'active' : '' }}" role="tab"
                            id="submissions-tab-{{ $card['key'] }}"
                            data-bs-toggle="tab" data-bs-target="#submissions-{{ $card['key'] }}"
                            aria-controls="submissions-{{ $card['key'] }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                        {{ $card['label'] }}
                        <span class="badge {{ $card['count'] ? 'bg-primary' : 'bg-light text-muted' }} ms-1">{{ number_format($card['count']) }}</span>
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="card-body">
        <div class="tab-content">
            @foreach ($stats as $card)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" role="tabpanel"
                     id="submissions-{{ $card['key'] }}" aria-labelledby="submissions-tab-{{ $card['key'] }}" tabindex="0">

                    @if ($card['rows']->isEmpty())
                        <p class="text-muted text-center py-4 mb-0">No {{ strtolower($card['label']) }} {{ ['today' => 'yet today', 'yesterday' => 'yesterday', '7d' => 'in the last 7 days'][$range->key] ?? 'for ' . $range->label() }}.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover table-nowrap align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">Time</th>
                                        @if ($card['key'] === 'cart_orders')
                                            <th scope="col">Order #</th>
                                        @endif
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Phone</th>
                                        @if ($card['key'] === 'cart_orders')
                                            <th scope="col" class="text-end">Items</th>
                                            <th scope="col" class="text-end">Units</th>
                                            <th scope="col">Status</th>
                                        @else
                                            <th scope="col">Product</th>
                                            <th scope="col" class="text-end">Qty</th>
                                        @endif
                                        <th scope="col"><span class="visually-hidden">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($card['rows'] as $row)
                                        @php
                                            $url = \App\Support\SubmissionTypes::recordUrl($row);
                                            $product = $card['key'] === 'orders'
                                                ? optional($row->product)->product_name
                                                : ($row->product_name ?: $row->box_style);
                                        @endphp
                                        <tr>
                                            <td class="text-muted">{{ $row->created_at->copy()->setTimezone($tz)->format($timeFormat) }}</td>
                                            @if ($card['key'] === 'cart_orders')
                                                <td><a href="{{ $url }}" class="fw-medium">{{ $row->order_number }}</a></td>
                                            @endif
                                            <td class="fw-medium">{{ $row->name }}</td>
                                            <td><a href="mailto:{{ $row->email }}" class="text-reset">{{ $row->email }}</a></td>
                                            <td>{{ $row->phone }}</td>
                                            @if ($card['key'] === 'cart_orders')
                                                <td class="text-end">{{ number_format((int) $row->items_count) }}</td>
                                                <td class="text-end">{{ number_format((int) $row->total_quantity) }}</td>
                                                <td><span class="badge {{ $statusClasses[$row->status] ?? 'bg-secondary-subtle text-secondary' }}">{{ ucfirst($row->status) }}</span></td>
                                            @else
                                                <td class="text-truncate" style="max-width: 260px;" title="{{ $product }}">{{ $product ?: '—' }}</td>
                                                <td class="text-end">{{ $row->quantity ? number_format((int) $row->quantity) : '—' }}</td>
                                            @endif
                                            <td class="text-end">
                                                <a href="{{ $url }}" class="btn btn-sm btn-soft-primary">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="text-muted small">
                                @if ($card['count'] > $card['rows']->count())
                                    Showing the latest {{ $card['rows']->count() }} of {{ number_format($card['count']) }}
                                @else
                                    {{ number_format($card['count']) }} {{ \Illuminate\Support\Str::plural('submission', $card['count']) }}
                                @endif
                            </span>
                            <a href="{{ $card['url'] }}" class="btn btn-sm btn-soft-secondary">View all {{ $card['label'] }}</a>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
