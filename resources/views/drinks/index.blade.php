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
                        <span class="badge badge-type">{{ ucfirst($drink->type) }}</span>
                    </div>
                    {{-- Sizelar --}}
                    <div class="sizes-row">
                        @foreach($drink->sizes as $size)
                            <div class="size-chip">
                                <span class="size-label">{{ $size->label }}</span>
                                <span class="size-ml">{{ $size->ml }}ml</span>
                                <span class="size-price">{{ number_format($size->price) }}</span>
                            </div>
                        @endforeach
                        @if($drink->sizes->isEmpty())
                            <span style="font-size:12px;color:var(--text-muted)">Narx belgilanmagan</span>
                        @endif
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
                        @csrf @method('DELETE')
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
                <p>Ichimliklar topilmadi</p>
                <a href="{{ route('drinks.create') }}" class="btn-primary" style="margin-top:14px">+ Qo'shish</a>
            </div>
        @endforelse
    </div>

    @if($drinks->hasPages())
        <div class="pagination">{{ $drinks->appends(request()->query())->links('vendor.pagination.custom') }}</div>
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
            padding: 7px 16px;
            border-radius: 20px;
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

        .drinks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 14px;
        }

        .drink-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #ede3d8;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .drink-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(111, 61, 42, 0.1);
        }

        .drink-thumb {
            height: 120px;
            background: linear-gradient(135deg, var(--cream-2), var(--coffee-light));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 44px;
            overflow: hidden;
        }

        .drink-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .drink-info {
            padding: 12px 14px;
            flex: 1;
        }

        .drink-name {
            font-size: 15px;
            font-weight: 600;
            color: var(--coffee-dark);
            margin-bottom: 6px;
        }

        .drink-meta {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 10px;
        }

        .badge-type {
            background: rgba(192, 120, 80, 0.12);
            color: var(--coffee-warm);
        }

        .sizes-row {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .size-chip {
            background: var(--cream);
            border: 1px solid #e8ddd5;
            border-radius: 10px;
            padding: 4px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-width: 54px;
        }

        .size-label {
            font-size: 13px;
            font-weight: 700;
            color: var(--coffee-dark);
            line-height: 1;
        }

        .size-ml {
            font-size: 10px;
            color: var(--text-muted);
            line-height: 1.2;
        }

        .size-price {
            font-size: 11px;
            font-weight: 600;
            color: var(--coffee-warm);
            margin-top: 2px;
        }

        .drink-actions {
            display: flex;
            gap: 6px;
            padding: 0 14px 12px;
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
            padding: 60px;
            background: white;
            border-radius: 16px;
            border: 1px solid #ede3d8;
            color: var(--text-muted);
        }

        .empty-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }
    </style>
@endsection