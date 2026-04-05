@extends('layouts.app')

@section('title', 'Kafe ombori')
@section('page-title', 'Kafe ombori')
@section('page-subtitle', 'Joriy zaxira')

@section('content')

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomi</th>
                        <th>Turi</th>
                        <th>O'lchami</th>
                        <th>Birlik</th>
                        <th>Miqdor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="item-name">
                                    @php $icons = ['kofe' => '☕', 'choy' => '🍵', 'moxito' => '🧃', 'boshqa' => '🥤']; @endphp
                                    {{ $icons[$item->type] ?? '📦' }} {{ $item->name }}
                                </div>
                            </td>
                            <td>
                                @if($item->type)
                                    <span
                                        class="badge {{ match ($item->type) { 'kofe' => 'badge-brown', 'choy' => 'badge-green', 'moxito' => 'badge-blue', default => 'badge-orange'} }}">
                                        {{ ucfirst($item->type) }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $item->size ?? '—' }}</td>
                            <td>{{ $item->unit }}</td>
                            <td><strong>{{ number_format($item->amount) }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-row">
                                Kafe ombori bo'sh —
                                <a href="{{ route('main-warehouse.index') }}" style="color:var(--coffee-warm)">Katta ombordan
                                    o'tkazing</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



@endsection

@section('styles')
    <style>
        .empty-row {
            text-align: center;
            color: var(--text-muted);
            padding: 40px !important;
        }

        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .text-muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        .badge-brown {
            background: rgba(192, 120, 80, 0.15);
            color: var(--coffee-warm);
        }

        .section-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0 16px;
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
    </style>
@endsection