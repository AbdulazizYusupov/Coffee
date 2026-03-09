@extends('layouts.app')

@section('title', 'Mahsulotlar')
@section('page-title', 'Mahsulotlar')
@section('page-subtitle', 'Ombordagi mahsulotlar')

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('products.create') }}" class="btn-primary">+ Yangi mahsulot</a>
    </div>

    <div class="search-bar">
        <form method="GET" action="{{ route('products.index') }}">
            <input type="text" name="search" placeholder="🔍  Mahsulot nomi bo'yicha qidirish..."
                value="{{ request('search') }}" />
            @if(request('search'))
                <a href="{{ route('products.index') }}" class="clear-search">✕</a>
            @endif
        </form>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nomi</th>
                        <th>Miqdor</th>
                        <th>Xarid narxi</th>
                        <th>Ustama</th>
                        <th>Sotish narxi</th>
                        <th>Yaroqlilik</th>
                        <th>Holat</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="product-cell">
                                    <div class="product-thumb">
                                        @if($product->photo)
                                            <img src="{{ Storage::url($product->photo) }}" alt="{{ $product->name }}" />
                                        @else
                                            <span>📦</span>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="product-name">{{ $product->name }}</div>
                                        <div class="product-sub">{{ $product->made_date?->format('d.m.Y') }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="{{ $product->count <= 5 ? 'low-stock' : '' }}">
                                    {{ $product->count }}
                                    @if($product->count <= 5)
                                        <span class="stock-warn">⚠️</span>
                                    @endif
                                </span>
                            </td>
                            <td>{{ number_format($product->start_price) }} so'm</td>
                            <td><span class="badge badge-blue">{{ $product->percent }}%</span></td>
                            <td><strong>{{ number_format($product->sell_price) }} so'm</strong></td>
                            <td>{{ $product->save_time }} kun</td>
                            <td>
                                <span class="badge {{ $product->status ? 'badge-green' : 'badge-red' }}">
                                    {{ $product->status ? 'Faol' : 'Nofaol' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('products.edit', $product) }}" class="btn-icon btn-icon-edit"
                                        title="Tahrir">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST"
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
                            <td colspan="9" class="empty-row">Mahsulotlar topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($products->hasPages())
        <div class="pagination">
            {{ $products->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .search-bar {
            margin-bottom: 16px;
            position: relative;
        }

        .search-bar form {
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 11px 18px;
            padding-right: 40px;
            background: white;
            border: 1.5px solid #e8ddd5;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--coffee-dark);
            outline: none;
            transition: border-color 0.2s;
        }

        .search-bar input:focus {
            border-color: var(--coffee-warm);
        }

        .clear-search {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
        }

        .product-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .product-thumb {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
            overflow: hidden;
        }

        .product-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .product-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .product-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .low-stock {
            color: #e67e22;
            font-weight: 500;
        }

        .stock-warn {
            font-size: 12px;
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