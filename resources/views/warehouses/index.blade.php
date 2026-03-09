@extends('layouts.app')

@section('title', 'Kafe ombori')
@section('page-title', 'Kafe ombori')
@section('page-subtitle', 'Joriy zaxira')

@section('content')

    <div class="warehouse-grid">
        @forelse($items as $item)
            <div class="warehouse-card">
                <div class="warehouse-icon">
                    @php
                        $icons = ['kofe' => '☕', 'choy' => '🍵', 'moxito' => '🧃', 'boshqa' => '🥤'];
                    @endphp
                    {{ $icons[$item->type] ?? '📦' }}
                </div>
                <div class="warehouse-info">
                    <div class="warehouse-name">{{ $item->name }}</div>
                    <div class="warehouse-meta">
                        @if($item->type)
                            <span class="badge badge-orange">{{ $item->type }}</span>
                        @endif
                        @if($item->size)
                            <span class="badge badge-blue">{{ $item->size }}</span>
                        @endif
                        <span class="badge badge-orange">{{ $item->unit }}</span>
                    </div>
                    <div class="warehouse-amount">
                        {{ number_format($item->amount) }}
                        <span class="warehouse-unit">{{ $item->unit }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">📦</div>
                <p>Kafe ombori bo'sh</p>
                <p class="empty-hint">Katta ombordan mahsulot o'tkazing</p>
                <a href="{{ route('main-warehouse.index') }}" class="btn-primary">Katta omborga o'tish</a>
            </div>
        @endforelse
    </div>

    @if($transfers->count())
        <div class="section-divider"><span>So'nggi o'tkazmalar</span></div>
        <div class="table-card">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Mahsulot</th>
                            <th>Miqdor</th>
                            <th>Sana</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transfers as $transfer)
                            <tr>
                                <td><span class="item-name">{{ $transfer->mainWarehouse->name }}</span></td>
                                <td>
                                    <strong>{{ number_format($transfer->amount) }}</strong>
                                    <span class="text-muted">{{ $transfer->mainWarehouse->unit }}</span>
                                </td>
                                <td><span class="date-cell">{{ $transfer->created_at->format('d.m.Y H:i') }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .warehouse-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .warehouse-card {
            background: white;
            border: 1px solid #ede3d8;
            border-radius: 16px;
            padding: 18px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .warehouse-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(111, 61, 42, 0.1);
        }

        .warehouse-icon {
            font-size: 22px;
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .warehouse-info {
            flex: 1;
        }

        .warehouse-name {
            font-size: 14px;
            font-weight: 600;
            color: var(--coffee-dark);
            margin-bottom: 6px;
        }

        .warehouse-meta {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }

        .warehouse-amount {
            font-size: 22px;
            font-family: 'Playfair Display', serif;
            color: var(--coffee-dark);
            display: flex;
            align-items: baseline;
            gap: 4px;
        }

        .warehouse-amount.low {
            color: #e67e22;
        }

        .warehouse-unit {
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            color: var(--text-muted);
        }

        .empty-state {
            grid-column: 1/-1;
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 16px;
            border: 1px solid #ede3d8;
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .empty-state p {
            color: var(--text-muted);
            margin-bottom: 6px;
        }

        .empty-hint {
            font-size: 13px;
            margin-bottom: 20px !important;
        }

        .section-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .section-divider span {
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            white-space: nowrap;
        }

        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e8ddd5;
        }

        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 12px;
        }

        .date-cell {
            font-size: 13px;
            color: var(--text-muted);
        }

        @media (max-width: 480px) {
            .warehouse-grid {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
@endsection