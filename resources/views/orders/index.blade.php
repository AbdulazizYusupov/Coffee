@extends('layouts.app')

@section('title', 'Buyurtmalar')
@section('page-title', 'Buyurtmalar')
@section('page-subtitle', 'Barcha buyurtmalar')

@section('content')

    <div class="section-header">
        <div class="filter-tabs">
            <a href="{{ route('orders.index') }}" class="tab {{ !request('date') ? 'active' : '' }}">Barchasi</a>
            <a href="{{ route('orders.index', ['date' => today()->format('Y-m-d')]) }}"
                class="tab {{ request('date') == today()->format('Y-m-d') ? 'active' : '' }}">Bugun</a>
        </div>
        <div class="header-right">
            <form method="GET" action="{{ route('orders.index') }}" class="date-filter">
                <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" />
            </form>
            <a href="{{ route('orders.create') }}" class="btn-primary">+ Yangi buyurtma</a>
        </div>
    </div>

    {{-- Kunlik statistika --}}
    <div class="day-stats">
        <div class="day-stat">
            <span class="day-stat-label">Jami buyurtma</span>
            <span class="day-stat-value">{{ $orders->total() }}</span>
        </div>
        <div class="day-stat">
            <span class="day-stat-label">Jami ichimlik</span>
            <span class="day-stat-value">{{ $orders->sum(fn($o) => $o->orderDrinks->sum('count')) }}</span>
        </div>
        <div class="day-stat">
            <span class="day-stat-label">Jami mahsulot</span>
            <span class="day-stat-value">{{ $orders->sum('product_count') }}</span>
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
                        <th>Vaqt</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                @if($order->orderDrinks->count())
                                    <div class="drinks-list">
                                        @foreach($order->orderDrinks as $od)
                                            <div class="drink-row">
                                                <span class="drink-row-name">
                                                    ☕ {{ $od->drink->name }}
                                                    @if($od->count > 1)
                                                        <span class="count-x">×{{ $od->count }}</span>
                                                    @endif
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
                                    <div class="order-item">
                                        <span class="item-name">{{ $order->product->name }}</span>
                                        @if($order->product_count > 1)
                                            <span class="item-sub">×{{ $order->product_count }}</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                <div class="order-item">
                                    <span class="item-name">{{ \Carbon\Carbon::parse($order->date)->format('d.m.Y') }}</span>
                                    <span class="item-sub">{{ \Carbon\Carbon::parse($order->time)->format('H:i') }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('orders.edit', $order) }}" class="btn-icon btn-icon-edit" title="Tahrir">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST"
                                        onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-icon-delete" title="O'chirish">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6" />
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-row">Buyurtmalar topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
        <div class="pagination">
            {{ $orders->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .filter-tabs {
            display: flex;
            gap: 6px;
        }

        .tab {
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
            color: var(--text-muted);
            background: white;
            border: 1px solid #e8ddd5;
            transition: all 0.2s;
        }

        .tab.active {
            background: var(--coffee-warm);
            color: white;
            border-color: var(--coffee-warm);
        }

        .header-right {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .date-filter input {
            padding: 8px 12px;
            border: 1.5px solid #e8ddd5;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 13px;
            color: var(--coffee-dark);
            outline: none;
            cursor: pointer;
        }

        .date-filter input:focus {
            border-color: var(--coffee-warm);
        }

        .day-stats {
            display: flex;
            gap: 14px;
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
            line-height: 1;
        }

        .drinks-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .drink-row {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .drink-row-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .count-x {
            font-size: 12px;
            color: var(--coffee-warm);
            font-weight: 600;
        }

        .additions-inline {
            display: flex;
            flex-wrap: wrap;
            gap: 3px;
        }

        .order-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .item-sub {
            font-size: 12px;
            color: var(--text-muted);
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

        @media (max-width: 768px) {
            .section-header {
                flex-wrap: wrap;
                gap: 10px;
            }

            .header-right {
                flex-wrap: wrap;
            }
        }
    </style>
@endsection