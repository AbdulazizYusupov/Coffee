@extends('layouts.app')

@section('title', 'Kategoriyalar')
@section('page-title', 'Kategoriyalar')
@section('page-subtitle', 'Ichimlik kategoriyalari')

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('categories.create') }}" class="btn-primary">+ Yangi kategoriya</a>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomi</th>
                        <th>Ichimliklar soni</th>
                        <th>Holat</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <a href="{{ route('categories.show', $category) }}" class="cat-link">
                                    🗂️ {{ $category->name }}
                                </a>
                            </td>
                            <td>
                                <span class="badge badge-blue">{{ $category->drinks_count ?? $category->drinks()->count() }}
                                    ta</span>
                            </td>
                            <td>
                                <span class="badge {{ $category->status ? 'badge-green' : 'badge-red' }}">
                                    {{ $category->status ? 'Faol' : 'Nofaol' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('categories.show', $category) }}" class="btn-icon btn-icon-view"
                                        title="Ko'rish">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('categories.edit', $category) }}" class="btn-icon btn-icon-edit"
                                        title="Tahrir">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST"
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
                            <td colspan="5" class="empty-row">Kategoriyalar topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($categories->hasPages())
        <div class="pagination">
            {{ $categories->links('vendor.pagination.custom') }}
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .cat-link {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-warm);
            text-decoration: none;
        }

        .cat-link:hover {
            text-decoration: underline;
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

        .btn-icon-view {
            background: #eafaf1;
            color: #27ae60;
        }

        .btn-icon-view:hover {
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