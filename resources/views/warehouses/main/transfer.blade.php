@extends('layouts.app')

@section('title', 'Kafe omboriga o\'tkazish')
@section('page-title', 'Kafe omboriga o\'tkazish')
@section('page-subtitle', $mainWarehouse->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('main-warehouse.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="transfer-layout">

        <div class="form-card" style="max-width: 480px;">

            <div class="product-info">
                <div class="product-info-icon">📦</div>
                <div>
                    <div class="product-info-name">{{ $mainWarehouse->name }}</div>
                    @if($mainWarehouse->size)
                        <div class="product-info-meta">O'lchami: {{ $mainWarehouse->size }}</div>
                    @endif
                    <div class="product-info-meta">Turi: <strong>{{ $mainWarehouse->unit }}</strong></div>
                    <div class="product-info-stock">
                        Katta omborда: <strong>{{ number_format($mainWarehouse->amount) }}
                            {{ $mainWarehouse->unit }}</strong>
                    </div>
                </div>
            </div>

            <form action="{{ route('main-warehouse.transfer', $mainWarehouse) }}" method="POST">
                @csrf

                <div class="form-grid" style="padding: 20px 24px;">
                    <div class="form-group full">
                        <label>O'tkazish miqdori ({{ $mainWarehouse->unit }}) <span class="req">*</span></label>
                        <input type="number" name="amount" id="transferAmount" value="{{ old('amount') }}" placeholder="0"
                            min="1" max="{{ $mainWarehouse->amount }}" oninput="updatePreview()" />
                        <span class="field-hint">Maksimal: {{ number_format($mainWarehouse->amount) }}
                            {{ $mainWarehouse->unit }}</span>
                        @error('amount') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group full">
                        <div class="transfer-preview" id="transferPreview" style="display:none">
                            <div class="transfer-side">
                                <span class="transfer-side-label">Katta ombor</span>
                                <span class="transfer-side-current">{{ number_format($mainWarehouse->amount) }}</span>
                                <span class="transfer-side-arrow">↓</span>
                                <span class="transfer-side-new" id="previewMainNew">—</span>
                                <span class="transfer-side-unit">{{ $mainWarehouse->unit }}</span>
                            </div>
                            <div class="transfer-arrow-mid">→</div>
                            <div class="transfer-side">
                                <span class="transfer-side-label">Kafe ombori</span>
                                <span class="transfer-side-amount" id="previewAmount">0</span>
                                <span class="transfer-side-unit">{{ $mainWarehouse->unit }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">→ O'tkazish</button>
                    <a href="{{ route('main-warehouse.index') }}" class="btn-secondary">Bekor qilish</a>
                </div>
            </form>
        </div>

        {{-- Transfer tarixi --}}
        <div class="transfer-history">
            <div class="history-title">📋 O'tkazish tarixi</div>
            @forelse($mainWarehouse->transfers()->latest()->take(15)->get() as $transfer)
                <div class="history-item">
                    <div class="history-amount">{{ number_format($transfer->amount) }} {{ $mainWarehouse->unit }}</div>
                    <div class="history-date">{{ $transfer->created_at->format('d.m.Y H:i') }}</div>
                </div>
            @empty
                <div class="history-empty">Hali o'tkazmalar yo'q</div>
            @endforelse
        </div>

    </div>

@endsection

@section('styles')
    <style>
        .req {
            color: #e74c3c;
        }

        .field-hint {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
            display: block;
        }

        .transfer-layout {
            display: grid;
            grid-template-columns: 1fr 260px;
            gap: 20px;
            align-items: start;
        }

        .product-info {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            padding: 20px 24px;
            border-bottom: 1px solid #f0e8df;
        }

        .product-info-icon {
            font-size: 28px;
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .product-info-name {
            font-size: 18px;
            font-weight: 600;
            color: var(--coffee-dark);
            margin-bottom: 4px;
        }

        .product-info-meta {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 2px;
        }

        .product-info-meta strong {
            color: var(--coffee-warm);
        }

        .product-info-stock {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .product-info-stock strong {
            color: var(--coffee-warm);
        }

        .transfer-preview {
            display: flex;
            align-items: center;
            gap: 12px;
            background: #eafaf1;
            border: 1px solid #a9dfbf;
            border-radius: 12px;
            padding: 16px;
        }

        .transfer-side {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            flex: 1;
        }

        .transfer-side-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
        }

        .transfer-side-current {
            font-size: 20px;
            font-weight: 600;
            color: var(--coffee-dark);
        }

        .transfer-side-arrow {
            font-size: 14px;
            color: #e74c3c;
        }

        .transfer-side-new {
            font-size: 20px;
            font-weight: 600;
            color: #e74c3c;
        }

        .transfer-side-unit {
            font-size: 11px;
            color: var(--text-muted);
        }

        .transfer-side-amount {
            font-size: 26px;
            font-weight: 700;
            color: #27ae60;
            font-family: 'Playfair Display', serif;
        }

        .transfer-arrow-mid {
            font-size: 22px;
            color: #27ae60;
        }

        .transfer-history {
            background: white;
            border: 1px solid #ede3d8;
            border-radius: 16px;
            padding: 20px;
        }

        .history-title {
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            color: var(--coffee-dark);
            margin-bottom: 14px;
            padding-bottom: 10px;
            border-bottom: 1px solid #f0e8df;
        }

        .history-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 9px 0;
            border-bottom: 1px dashed #f0e8df;
        }

        .history-item:last-child {
            border-bottom: none;
        }

        .history-amount {
            font-size: 14px;
            font-weight: 600;
            color: #27ae60;
        }

        .history-date {
            font-size: 11px;
            color: var(--text-muted);
        }

        .history-empty {
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
            padding: 20px 0;
        }

        @media (max-width: 900px) {
            .transfer-layout {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        const mainAmount = {{ $mainWarehouse->amount }};

        function updatePreview() {
            const amount = parseInt(document.getElementById('transferAmount').value) || 0;
            const preview = document.getElementById('transferPreview');

            if (amount > 0 && amount <= mainAmount) {
                document.getElementById('previewMainNew').textContent = (mainAmount - amount).toLocaleString();
                document.getElementById('previewAmount').textContent = amount.toLocaleString();
                preview.style.display = 'flex';
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
@endsection