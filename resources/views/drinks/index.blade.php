@extends('layouts.app')

@section('title', 'Ichimliklar')
@section('page-title', 'Ichimliklar')
@section('page-subtitle', 'Menudagi ichimliklar')

@section('content')

    <div class="section-header">
        <div class="filter-tabs">
            <a href="{{ route('drinks.index') }}" class="tab {{ !request('category') ? 'active' : '' }}">Barchasi</a>
            @foreach($categories as $cat)
                <a href="{{ route('drinks.index', ['category' => $cat->id]) }}"
                    class="tab {{ request('category') == $cat->id ? 'active' : '' }}">
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
        <a href="{{ route('drinks.create') }}" class="btn-primary">+ Yangi ichimlik</a>
    </div>

    <div class="drinks-grid">
        @forelse($drinks as $drink)
            <div class="drink-card">
                <div class="drink-thumb">
                    @if($drink->photo)
                        <img src="{{ Storage::url($drink->photo) }}" alt="{{ $drink->name }}" />
                    @else
                        @php $icons = ['kofe' => '☕', 'choy' => '🍵', 'moxito' => '🧃', 'boshqa' => '🥤']; @endphp
                        {{ $icons[$drink->type] ?? '☕' }}
                    @endif
                </div>
                <div class="drink-info">
                    <div class="drink-name">{{ $drink->name }}</div>
                    <div class="drink-meta">
                        @if($drink->category)
                            <span class="badge badge-blue">{{ $drink->category->name }}</span>
                        @endif
                        <span class="drink-type">{{ ucfirst($drink->type) }}</span>
                    </div>
                    <div class="drink-bottom">
                        <span class="drink-size">{{ $drink->size }} ml</span>
                        <span class="drink-price">{{ number_format($drink->price) }} so'm</span>
                    </div>
                </div>
                <div class="drink-actions">
                    <a href="{{ route('drinks.edit', $drink) }}" class="btn-icon btn-icon-edit" title="Tahrir">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                    </a>
                    <form action="{{ route('drinks.destroy', $drink) }}" method="POST"
                        onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-icon btn-icon-delete" title="O'chirish">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-icon">☕</div>
                <p>Hali ichimliklar qo'shilmagan</p>
                <a href="{{ route('drinks.create') }}" class="btn-primary">+ Birinchi ichimlikni qo'shish</a>
            </div>
        @endforelse
    </div>

    @if($drinks->hasPages())
        <div class="pagination">
            {{ $drinks->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .filter-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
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

        .drinks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 16px;
        }

        .drink-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #ede3d8;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .drink-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(111, 61, 42, 0.1);
        }

        .drink-thumb {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            overflow: hidden;
        }

        .drink-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .drink-info {
            flex: 1;
            min-width: 0;
        }

        .drink-name {
            font-size: 15px;
            font-weight: 500;
            color: var(--coffee-dark);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .drink-meta {
            display: flex;
            gap: 6px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 4px;
        }

        .drink-type {
            font-size: 11px;
            font-weight: 600;
            color: var(--coffee-warm);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .drink-bottom {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .drink-size {
            font-size: 12px;
            color: var(--text-muted);
            background: var(--cream);
            padding: 2px 8px;
            border-radius: 20px;
        }

        .drink-price {
            font-size: 13px;
            font-weight: 600;
            color: var(--coffee-dark);
        }

        .drink-actions {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex-shrink: 0;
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
            margin-bottom: 20px;
        }

        @media (max-width: 480px) {
            .drinks-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection