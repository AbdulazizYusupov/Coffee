@extends('layouts.app')

@section('title', 'Yangi buyurtma')
@section('page-title', 'Yangi buyurtma')
@section('page-subtitle', 'Buyurtma qabul qilish')

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('orders.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="order-layout">

        {{-- LEFT: Forma --}}
        <div class="form-card order-form">
            <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                @csrf

                {{-- ICHIMLIKLAR --}}
                <div class="order-section">
                    <div class="order-section-header">
                        <div class="order-section-title">☕ Ichimliklar</div>
                        <button type="button" class="btn-add-drink" onclick="addDrinkRow()">+ Ichimlik qo'shish</button>
                    </div>

                    <div id="drinksContainer">
                        {{-- Birinchi ichimlik qatori --}}
                        <div class="drink-row-block" data-index="0">
                            <div class="drink-row-header">
                                <span class="drink-row-num">Ichimlik 1</span>
                                <button type="button" class="btn-remove-drink" onclick="removeDrink(this)"
                                    style="display:none">✕</button>
                            </div>
                            <div class="form-grid">
                                <div class="form-group">
                                    <label>Ichimlik turi</label>
                                    <select name="drinks[0][drink_id]" class="drink-select">
                                        <option value="">— Tanlang —</option>
                                        @foreach($drinks as $drink)
                                            <option value="{{ $drink->id }}" data-price="{{ $drink->price }}">
                                                {{ $drink->name }} ({{ $drink->size }}ml)
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Soni</label>
                                    <input type="number" name="drinks[0][count]" value="1" min="1" class="drink-count" />
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Qo'shimchalar <span class="optional">(bu ichimlik uchun)</span></label>
                                <div class="additions-grid">
                                    @foreach($additions as $addition)
                                        <label class="addition-item">
                                            <input type="checkbox" name="drinks[0][additions][]" value="{{ $addition->id }}"
                                                class="addition-check" />
                                            <span class="addition-label">
                                                <span class="addition-name">{{ $addition->name }}</span>
                                                <span class="addition-type">{{ number_format($addition->price) }} so'm</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- MAHSULOT --}}
                <div class="order-section">
                    <div class="order-section-title">📦 Mahsulot <span class="optional">(ixtiyoriy)</span></div>
                    <div class="form-grid">
                        <div class="form-group">
                            <select name="product_id" id="productSelect">
                                <option value="">— Tanlang —</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" data-price="{{ $product->sell_price }}">
                                        {{ $product->name }} — {{ number_format($product->sell_price) }} so'm
                                        ({{ $product->count }} dona)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <input type="number" name="product_count" value="1" min="1" />
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">✓ Buyurtmani saqlash</button>
                    <a href="{{ route('orders.index') }}" class="btn-secondary">Bekor qilish</a>
                </div>
            </form>
        </div>

        {{-- RIGHT: Summary --}}
        <div class="order-summary">
            <div class="summary-title">🧾 Xulosa</div>
            <div id="summaryContent">
                <p class="summary-empty">Hali hech narsa tanlanmagan</p>
            </div>
        </div>

    </div>

    {{-- Template (JS uchun) --}}
    <template id="drinkRowTemplate">
        <div class="drink-row-block" data-index="__INDEX__">
            <div class="drink-row-header">
                <span class="drink-row-num">Ichimlik __NUM__</span>
                <button type="button" class="btn-remove-drink" onclick="removeDrink(this)">✕</button>
            </div>
            <div class="form-grid">
                <div class="form-group">
                    <label>Ichimlik turi</label>
                    <select name="drinks[__INDEX__][drink_id]" class="drink-select">
                        <option value="">— Tanlang —</option>
                        @foreach($drinks as $drink)
                            <option value="{{ $drink->id }}" data-price="{{ $drink->price }}">
                                {{ $drink->name }} ({{ $drink->size }}ml)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Soni</label>
                    <input type="number" name="drinks[__INDEX__][count]" value="1" min="1" class="drink-count" />
                </div>
            </div>
            <div class="form-group">
                <label>Qo'shimchalar <span class="optional">(bu ichimlik uchun)</span></label>
                <div class="additions-grid">
                    @foreach($additions as $addition)
                        <label class="addition-item">
                            <input type="checkbox" name="drinks[__INDEX__][additions][]" value="{{ $addition->id }}"
                                class="addition-check" />
                            <span class="addition-label">
                                <span class="addition-name">{{ $addition->name }}</span>
                                <span class="addition-type">{{ number_format($addition->price) }} so'm</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </template>

@endsection

@section('styles')
    <style>
        .optional {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 300;
            text-transform: none;
            letter-spacing: 0;
        }

        .alert-error {
            background: #fdf0ee;
            border: 1px solid #f5c6c6;
            border-radius: 10px;
            padding: 12px 16px;
            color: #c0392b;
            font-size: 14px;
            margin-bottom: 16px;
        }

        .order-layout {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 20px;
            align-items: start;
        }

        .order-form {
            padding: 0;
            overflow: hidden;
        }

        .order-section {
            padding: 20px 24px;
            border-bottom: 1px solid #f0e8df;
        }

        .order-section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .order-section-title {
            font-size: 13px;
            font-weight: 600;
            color: var(--coffee-mid);
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .form-card .form-actions {
            padding: 20px 24px;
            background: var(--cream);
            border-top: 1px solid #f0e8df;
        }

        /* Drink rows */
        .drink-row-block {
            background: var(--cream);
            border: 1px solid #e8ddd5;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
        }

        .drink-row-block:last-child {
            margin-bottom: 0;
        }

        .drink-row-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }

        .drink-row-num {
            font-size: 12px;
            font-weight: 600;
            color: var(--coffee-warm);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-remove-drink {
            background: #fdf0ee;
            color: #e74c3c;
            border: none;
            border-radius: 6px;
            width: 24px;
            height: 24px;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .btn-remove-drink:hover {
            background: #e74c3c;
            color: white;
        }

        .btn-add-drink {
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            color: white;
            border: none;
            border-radius: 10px;
            padding: 7px 14px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: opacity 0.2s;
        }

        .btn-add-drink:hover {
            opacity: 0.9;
        }

        /* Additions */
        .additions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 6px;
        }

        .addition-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            background: white;
            border: 1.5px solid #e8ddd5;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }

        .addition-item:hover {
            border-color: var(--coffee-warm);
        }

        .addition-item input[type="checkbox"] {
            display: none;
        }

        .addition-item:has(input:checked) {
            background: rgba(192, 120, 80, 0.1);
            border-color: var(--coffee-warm);
        }

        .addition-label {
            display: flex;
            flex-direction: column;
            gap: 1px;
            pointer-events: none;
        }

        .addition-name {
            font-size: 12px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .addition-type {
            font-size: 10px;
            color: var(--text-muted);
        }

        /* Summary */
        .order-summary {
            background: white;
            border: 1px solid #ede3d8;
            border-radius: 16px;
            padding: 20px;
            position: sticky;
            top: 80px;
        }

        .summary-title {
            font-family: 'Playfair Display', serif;
            font-size: 18px;
            color: var(--coffee-dark);
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid #f0e8df;
        }

        .summary-empty {
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
            padding: 16px 0;
        }

        .summary-drink {
            padding: 10px 0;
            border-bottom: 1px dashed #f0e8df;
        }

        .summary-drink:last-child {
            border-bottom: none;
        }

        .summary-drink-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .summary-drink-adds {
            display: flex;
            flex-wrap: wrap;
            gap: 3px;
            margin-top: 4px;
        }

        @media (max-width: 900px) {
            .order-layout {
                grid-template-columns: 1fr;
            }

            .order-summary {
                position: static;
            }
        }

        @media (max-width: 480px) {
            .additions-grid {
                grid-template-columns: 1fr 1fr;
            }

            .order-section {
                padding: 14px;
            }
        }
    </style>
@endsection

@section('scripts')
    <script>
        let drinkCount = 1;

        function addDrinkRow() {
            const template = document.getElementById('drinkRowTemplate').innerHTML;
            const html = template
                .replaceAll('__INDEX__', drinkCount)
                .replaceAll('__NUM__', drinkCount + 1);

            const wrapper = document.createElement('div');
            wrapper.innerHTML = html;
            document.getElementById('drinksContainer').appendChild(wrapper.firstElementChild);

            // Remove tugmalarini ko'rsat
            updateRemoveButtons();
            drinkCount++;
        }

        function removeDrink(btn) {
            btn.closest('.drink-row-block').remove();
            updateRemoveButtons();
            renumberDrinks();
        }

        function updateRemoveButtons() {
            const rows = document.querySelectorAll('.drink-row-block');
            rows.forEach((row, i) => {
                const btn = row.querySelector('.btn-remove-drink');
                btn.style.display = rows.length > 1 ? 'flex' : 'none';
            });
        }

        function renumberDrinks() {
            document.querySelectorAll('.drink-row-num').forEach((el, i) => {
                el.textContent = `Ichimlik ${i + 1}`;
            });
        }

        // Summary yangilash
        document.addEventListener('change', updateSummary);
        document.addEventListener('input', updateSummary);

        function updateSummary() {
            const rows = document.querySelectorAll('.drink-row-block');
            const content = document.getElementById('summaryContent');
            let html = '';
            let hasAny = false;

            rows.forEach((row, i) => {
                const sel = row.querySelector('.drink-select');
                const count = row.querySelector('.drink-count')?.value || 1;
                if (!sel.value) return;
                hasAny = true;

                const optText = sel.options[sel.selectedIndex].text.split('(')[0].trim();
                const adds = [...row.querySelectorAll('.addition-check:checked')]
                    .map(cb => cb.closest('.addition-item').querySelector('.addition-name').textContent);

                html += `<div class="summary-drink">
                    <div class="summary-drink-name">☕ ${optText}${count > 1 ? ' ×' + count : ''}</div>
                    ${adds.length ? '<div class="summary-drink-adds">' + adds.map(a => `<span class="badge badge-blue" style="font-size:11px">${a}</span>`).join('') + '</div>' : ''}
                </div>`;
            });

            content.innerHTML = hasAny ? html : '<p class="summary-empty">Hali hech narsa tanlanmagan</p>';
        }

        updateRemoveButtons();
    </script>
@endsection