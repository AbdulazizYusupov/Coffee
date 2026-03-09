@extends('layouts.app')

@section('title', 'Xarajatlar')
@section('page-title', 'Xarajatlar')
@section('page-subtitle', 'Barcha xarajatlar')

@section('content')

    <div class="section-header">
        <div class="filter-tabs">
            <a href="{{ route('expenses.index') }}" class="tab {{ !request('date') ? 'active' : '' }}">Barchasi</a>
            <a href="{{ route('expenses.index', ['date' => today()->format('Y-m-d')]) }}"
                class="tab {{ request('date') == today()->format('Y-m-d') ? 'active' : '' }}">Bugun</a>
        </div>
        <div class="header-right">
            <form method="GET" action="{{ route('expenses.index') }}" class="date-filter">
                <input type="date" name="date" value="{{ request('date') }}" onchange="this.form.submit()" />
            </form>
            <a href="{{ route('expenses.create') }}" class="btn-primary">+ Yangi xarajat</a>
        </div>
    </div>

    {{-- Statistika --}}
    <div class="day-stats">
        <div class="day-stat">
            <span class="day-stat-label">Jami xarajat</span>
            <span class="day-stat-value">{{ $expenses->total() }}</span>
        </div>
        <div class="day-stat">
            <span class="day-stat-label">Jami summa</span>
            <span class="day-stat-value">{{ number_format($expenses->sum('price')) }}</span>
            <span class="day-stat-unit">so'm</span>
        </div>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomi</th>
                        <th>Miqdor</th>
                        <th>Narx</th>
                        <th>Sana</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $expense)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><span class="expense-name">{{ $expense->name }}</span></td>
                            <td>{{ $expense->amount ?? '—' }}</td>
                            <td><strong>{{ number_format($expense->price) }} so'm</strong></td>
                            <td>
                                <span
                                    class="date-cell">{{ \Carbon\Carbon::parse($expense->created_at)->format('d.m.Y') }}</span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('expenses.edit', $expense) }}" class="btn-icon btn-icon-edit"
                                        title="Tahrir">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('expenses.destroy', $expense) }}" method="POST"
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
                            <td colspan="6" class="empty-row">Xarajatlar topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($expenses->hasPages())
        <div class="pagination">
            {{ $expenses->appends(request()->query())->links('vendor.pagination.custom') }}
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
            gap: 2px;
            min-width: 140px;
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

        .day-stat-unit {
            font-size: 12px;
            color: var(--text-muted);
        }

        .expense-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .date-cell {
            font-size: 13px;
            color: var(--text-muted);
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