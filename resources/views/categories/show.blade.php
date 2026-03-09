@extends('layouts.app')

@section('title', $category->name)
@section('page-title', $category->name)
@section('page-subtitle', 'Kategoriyaga tegishli ichimliklar')

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('categories.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    @if($drinks->count())
        <div class="drinks-grid">
            @foreach($drinks as $drink)
                <div class="drink-card">
                    <div class="drink-thumb">
                        @if($drink->photo)
                            <img src="{{ Storage::url($drink->photo) }}" alt="{{ $drink->name }}" />
                        @else
                            <span class="drink-emoji">
                                @if($drink->type === 'kofe') ☕
                                @elseif($drink->type === 'choy') 🍵
                                @elseif($drink->type === 'moxito') 🧃
                                @else 🥤
                                @endif
                            </span>
                        @endif
                    </div>
                    <div class="drink-info">
                        <div class="drink-name">{{ $drink->name }}</div>
                        <div class="drink-meta">
                            <span class="badge badge-blue">{{ $drink->size }} L</span>
                            <span
                                class="badge {{ $drink->type === 'kofe' ? 'badge-brown' : ($drink->type === 'choy' ? 'badge-green' : 'badge-orange') }}">
                                {{ match ($drink->type) { 'kofe' => '☕ Kofe', 'choy' => '🍵 Choy', 'moxito' => '🧃 Moxito', default => '🥤 Boshqa'} }}
                            </span>
                        </div>
                        <div class="drink-price">{{ number_format($drink->price) }} so'm</div>
                    </div>
                    <a href="{{ route('drinks.edit', $drink) }}" class="drink-edit-btn" title="Tahrir">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                        </svg>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <div class="empty-icon">🍵</div>
            <div class="empty-title">Bu kategoriyada ichimliklar yo'q</div>
            <a href="{{ route('drinks.create') }}" class="btn-primary" style="margin-top: 16px;">+ Ichimlik qo'shish</a>
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .drinks-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 10px;
        }

        .drink-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #ede3d8;
            overflow: hidden;
            display: flex;
            flex-direction: row;
            align-items: center;
            position: relative;
            transition: transform 0.2s, box-shadow 0.2s;
            padding: 10px 12px;
            gap: 12px;
        }

        .drink-card:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(111, 61, 42, 0.08);
        }

        .drink-thumb {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--cream-2), var(--coffee-light));
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            flex-shrink: 0;
        }

        .drink-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .drink-emoji {
            font-size: 26px;
        }

        .drink-info {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .drink-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .drink-meta {
            display: flex;
            gap: 4px;
            flex-wrap: wrap;
        }

        .drink-price {
            font-size: 13px;
            font-weight: 500;
            color: var(--coffee-warm);
        }

        .drink-edit-btn {
            width: 28px;
            height: 28px;
            background: var(--cream-2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #2980b9;
            text-decoration: none;
            flex-shrink: 0;
            opacity: 0;
            transition: opacity 0.2s, background 0.2s;
        }

        .drink-card:hover .drink-edit-btn {
            opacity: 1;
        }

        .drink-edit-btn:hover {
            background: #2980b9;
            color: white;
        }

        .badge-brown {
            background: rgba(192, 120, 80, 0.15);
            color: var(--coffee-warm);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 16px;
            border: 1px solid #ede3d8;
        }

        .empty-icon {
            font-size: 52px;
            margin-bottom: 12px;
        }

        .empty-title {
            font-size: 16px;
            color: var(--text-muted);
        }
    </style>
@endsection