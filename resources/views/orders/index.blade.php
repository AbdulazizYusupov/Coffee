@extends('layouts.app')

@section('title', 'Buyurtmalar')
@section('page-title', 'Buyurtmalar')
@section('page-subtitle', 'Barcha buyurtmalar')

@section('content')

    <div class="section-header">
        <div class="filter-tabs">
            <a href="{{ route('orders.index') }}"
                class="tab {{ !request('date') && !request('payment') ? 'active' : '' }}">Barchasi</a>
            <a href="{{ route('orders.index', ['date' => today()->format('Y-m-d')]) }}"
                class="tab {{ request('date') == today()->format('Y-m-d') && !request('payment') ? 'active' : '' }}">Bugun</a>
        </div>
        <div class="header-right">
            <form method="GET" action="{{ route('orders.index') }}" class="filter-form" id="filterForm">
                <input type="date" name="date" value="{{ request('date') }}"
                    onchange="document.getElementById('filterForm').submit()" />
                <select name="payment" onchange="document.getElementById('filterForm').submit()">
                    <option value="">Toʻlov turi</option>
                    <option value="cash" {{ request('payment') == 'cash' ? 'selected' : '' }}>💵 Naqd</option>
                    <option value="card" {{ request('payment') == 'card' ? 'selected' : '' }}>💳 Karta</option>
                </select>
            </form>
        </div>
    </div>

    <div class="day-stats">
        <div class="day-stat">
            <span class="day-stat-label">Jami buyurtma</span>
            <span class="day-stat-value">{{ $orders->total() }}</span>
        </div>
        <div class="day-stat">
            <span class="day-stat-label">Jami ichimlik</span>
            <span class="day-stat-value">{{ $orders->getCollection()->sum(fn($o) => $o->orderDrinks->sum('count')) }}</span>
        </div>
        <div class="day-stat">
            <span class="day-stat-label">Naqd</span>
            <span class="day-stat-value">{{ $orders->getCollection()->where('payment_type', 'cash')->count() }}</span>
        </div>
        <div class="day-stat">
            <span class="day-stat-label">Karta</span>
            <span class="day-stat-value">{{ $orders->getCollection()->where('payment_type', 'card')->count() }}</span>
        </div>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Ichimliklar</th>
                        <th>Mahsulot</th>
                        <th>To'lov</th>
                        <th>Vaqt</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $orders->firstItem() + $loop->index }}</td>
                            <td>
                                @if($order->orderDrinks->count())
                                    <div class="drinks-list">
                                        @foreach($order->orderDrinks as $od)
                                            <div class="drink-row">
                                                <span class="drink-row-name">
                                                    ☕ {{ $od->drink->name }}
                                                    @if($od->count > 1)<span class="count-x">×{{ $od->count }}</span>@endif
                                                </span>
                                                @if($od->additions->count())
                                                    <div class="additions-inline">
                                                        @foreach($od->additions as $add)
                                                            <span class="badge badge-blue">{{ $add->name }}</span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($order->product)
                                    <span class="product-badge">{{ $order->product->name }}</span>
                                    @if($order->product_count > 1)<span class="count-x">×{{ $order->product_count }}</span>@endif
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $order->payment_type === 'card' ? 'badge-blue' : 'badge-green' }}">
                                    {{ $order->payment_type === 'card' ? '💳 Karta' : '💵 Naqd' }}
                                </span>
                            </td>
                            <td class="text-muted">{{ \Carbon\Carbon::parse($order->date)->format('d.m') }}
                                {{ substr($order->time, 0, 5) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">Buyurtmalar topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="pagination">{{ $orders->appends(request()->query())->links('vendor.pagination.custom') }}</div>
    @endif

@endsection

@section('styles')
    <style>
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-tabs {
            display: flex;
            gap: 6px;
        }

        .tab {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            text-decoration: none;
            background: white;
            border: 1.5px solid #e8ddd5;
            transition: all 0.2s;
        }

        .tab.active,
        .tab:hover {
            background: var(--coffee-warm);
            color: white;
            border-color: var(--coffee-warm);
        }

        .header-right {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .filter-form {
            display: flex;
            gap: 8px;
        }

        .filter-form input,
        .filter-form select {
            padding: 8px 12px;
            border: 1.5px solid #e8ddd5;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--coffee-dark);
            background: white;
            outline: none;
        }

        .filter-form input:focus,
        .filter-form select:focus {
            border-color: var(--coffee-warm);
        }

        .day-stats {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .day-stat {
            background: white;
            border: 1px solid #ede3d8;
            border-radius: 12px;
            padding: 14px 20px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            min-width: 120px;
        }

        .day-stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
        }

        .day-stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--coffee-dark);
        }

        .drinks-list {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .drink-row {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .drink-row-name {
            font-size: 13px;
            font-weight: 500;
        }

        .count-x {
            font-size: 12px;
            color: var(--coffee-warm);
            font-weight: 600;
            margin-left: 4px;
        }

        .additions-inline {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
            margin-top: 2px;
        }

        .product-badge {
            font-size: 13px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        .empty-row {
            text-align: center;
            color: var(--text-muted);
            padding: 40px !important;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-icon-edit {
            background: #eaf3fb;
            color: #2980b9;
        }

        .btn-icon-edit:hover {
            background: #2980b9;
            color: white;
        }

        .btn-icon-delete {
            background: #fdf0ee;
            color: #e74c3c;
        }

        .btn-icon-delete:hover {
            background: #e74c3c;
            color: white;
        }
    </style>
@endsection