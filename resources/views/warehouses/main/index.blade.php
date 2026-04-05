@extends('layouts.app')

@section('title', 'Katta ombor')
@section('page-title', 'Katta ombor')
@section('page-subtitle', 'Asosiy omborxona')

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('main-warehouse.create') }}" class="btn-primary">+ Mahsulot qo'shish</a>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomi</th>
                        <th>O'lchami</th>
                        <th>Turi</th>
                        <th>Birlik</th>
                        <th>Miqdor</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="item-name">{{ $item->name }}</span></td>
                            <td>
                                @if($item->size)
                                    <span class="badge badge-blue">{{ $item->size }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($item->type)
                                    <span class="badge badge-green">{{ $item->type }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><span class="badge badge-orange">{{ $item->unit }}</span></td>
                            <td>
                                <span class="{{ $item->amount <= 10 ? 'low-stock' : 'item-amount' }}">
                                    {{ number_format($item->amount) }} {{ $item->unit }}
                                    @if($item->amount <= 10) ⚠️ @endif
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('main-warehouse.transfer-form', $item) }}"
                                        class="btn-icon btn-icon-transfer" title="Kafe omboriga o'tkazish">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="5" y1="12" x2="19" y2="12" />
                                            <polyline points="12 5 19 12 12 19" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('main-warehouse.edit', $item) }}" class="btn-icon btn-icon-edit"
                                        title="Tahrir">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('main-warehouse.destroy', $item) }}" method="POST"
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
                            <td colspan="7" class="empty-row">Katta omborxona bo'sh</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($items->hasPages())
        <div class="pagination">{{ $items->links('vendor.pagination.custom') }}</div>
    @endif

@endsection

@section('styles')
    <style>
        .item-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .item-amount {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .low-stock {
            color: #e67e22;
            font-weight: 500;
            font-size: 14px;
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

        .btn-icon-transfer {
            background: #eafaf1;
            color: #27ae60;
        }

        .btn-icon-transfer:hover {
            background: #27ae60;
            color: white;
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