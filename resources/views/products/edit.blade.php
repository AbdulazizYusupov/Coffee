@extends('layouts.app')

@section('title', 'Mahsulotni tahrirlash')
@section('page-title', 'Mahsulotni tahrirlash')
@section('page-subtitle', $product->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('products.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card">
        <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">

                {{-- PHOTO --}}
                <div class="form-group full">
                    <label>Rasm <span class="optional">(ixtiyoriy)</span></label>
                    <div class="photo-upload" onclick="document.getElementById('photoInput').click()">
                        @if($product->photo)
                            <img id="photoPreview" src="{{ Storage::url($product->photo) }}" alt="{{ $product->name }}" />
                            <div class="photo-placeholder" id="photoPlaceholder" style="display:none">
                        @else
                                <img id="photoPreview" src="" alt="" style="display:none" />
                                <div class="photo-placeholder" id="photoPlaceholder">
                            @endif
                                <span class="photo-icon">📷</span>
                                <span>Rasm tanlash</span>
                            </div>
                        </div>
                        <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none"
                            onchange="previewPhoto(this)" />
                        @if($product->photo)
                            <label class="remove-photo">
                                <input type="checkbox" name="remove_photo" value="1" /> Rasmni o'chirish
                            </label>
                        @endif
                        @error('photo') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomi <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}"
                            placeholder="Mahsulot nomi" />
                        @error('name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Miqdor <span class="req">*</span></label>
                        <input type="number" name="count" value="{{ old('count', $product->count) }}" placeholder="0"
                            min="0" />
                        <span class="field-hint">0 bo'lsa status avtomatik nofaol bo'ladi</span>
                        @error('count') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Xarid narxi (so'm) <span class="req">*</span></label>
                        <input type="number" name="start_price" id="startPrice"
                            value="{{ old('start_price', $product->start_price) }}" placeholder="0" min="0" />
                        @error('start_price') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Ustama foiz (%) <span class="calc-hint">— yoki sell_price kiriting</span></label>
                        <input type="number" name="percent" id="percent" value="{{ old('percent', $product->percent) }}"
                            placeholder="0" min="0" max="100" step="0.01" />
                        @error('percent') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Sotish narxi (so'm) <span class="calc-hint">— yoki percent kiriting</span></label>
                        <input type="number" name="sell_price" id="sellPrice"
                            value="{{ old('sell_price', $product->sell_price) }}" placeholder="Avtomatik hisoblanadi"
                            min="0" />
                        @error('sell_price') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Yaroqlilik muddati (kun) <span class="req">*</span></label>
                        <input type="number" name="save_time" value="{{ old('save_time', $product->save_time) }}"
                            placeholder="30" min="1" />
                        @error('save_time') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Ishlab chiqarilgan sana <span class="req">*</span></label>
                        <input type="date" name="made_date"
                            value="{{ old('made_date', $product->made_date?->format('Y-m-d')) }}" />
                        @error('made_date') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                </div>

                <div class="price-preview">
                    <div class="price-row">
                        <span>Xarid narxi</span>
                        <span id="previewStart">{{ number_format($product->start_price) }} so'm</span>
                    </div>
                    <div class="price-divider">+</div>
                    <div class="price-row">
                        <span>Ustama</span>
                        <span id="previewPercent">{{ $product->percent }}%</span>
                    </div>
                    <div class="price-divider">=</div>
                    <div class="price-row total">
                        <span>Sotish narxi</span>
                        <span id="previewSell">{{ number_format($product->sell_price) }} so'm</span>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">✓ Saqlash</button>
                    <a href="{{ route('products.index') }}" class="btn-secondary">Bekor qilish</a>
                </div>
        </form>
    </div>

@endsection

@section('styles')
    <style>
        .req {
            color: #e74c3c;
        }

        .optional {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 300;
            text-transform: none;
            letter-spacing: 0;
        }

        .field-hint {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 4px;
            display: block;
        }

        .calc-hint {
            font-size: 11px;
            color: var(--coffee-warm);
            font-weight: 400;
            text-transform: none;
            letter-spacing: 0;
        }

        .photo-upload {
            width: 160px;
            height: 160px;
            border: 2px dashed #e8ddd5;
            border-radius: 16px;
            cursor: pointer;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: border-color 0.2s;
            background: var(--cream);
        }

        .photo-upload:hover {
            border-color: var(--coffee-warm);
        }

        .photo-upload img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: var(--text-muted);
            font-size: 13px;
        }

        .photo-icon {
            font-size: 32px;
        }

        .remove-photo {
            font-size: 12px;
            color: #e74c3c;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 8px;
        }

        .price-preview {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            background: var(--cream);
            border: 1px solid #e8ddd5;
            border-radius: 14px;
            padding: 20px 24px;
            margin-top: 20px;
        }

        .price-row {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .price-row span:first-child {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-muted);
        }

        .price-row span:last-child {
            font-size: 20px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .price-row.total span:last-child {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            color: var(--coffee-warm);
        }

        .price-divider {
            font-size: 22px;
            color: var(--text-muted);
            font-weight: 300;
            margin-top: 10px;
        }
    </style>
@endsection

@section('scripts')
    <script>
        function previewPhoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('photoPreview').src = e.target.result;
                    document.getElementById('photoPreview').style.display = 'block';
                    document.getElementById('photoPlaceholder').style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        const startEl = document.getElementById('startPrice');
        const percentEl = document.getElementById('percent');
        const sellEl = document.getElementById('sellPrice');

        function calcFromPercent() {
            const start = parseFloat(startEl.value) || 0;
            const percent = parseFloat(percentEl.value);
            if (!start || isNaN(percent)) return;
            const sell = Math.round(start + (start * percent / 100));
            sellEl.value = sell;
            updatePreview(start, percent, sell);
        }

        function calcFromSell() {
            const start = parseFloat(startEl.value) || 0;
            const sell = parseFloat(sellEl.value);
            if (!start || isNaN(sell) || sell < start) return;
            const percent = (((sell - start) / start) * 100).toFixed(2);
            percentEl.value = percent;
            updatePreview(start, percent, sell);
        }

        function updatePreview(start, percent, sell) {
            document.getElementById('previewStart').textContent = Number(start).toLocaleString() + ' so\'m';
            document.getElementById('previewPercent').textContent = Number(percent).toFixed(2) + '%';
            document.getElementById('previewSell').textContent = Number(sell).toLocaleString() + ' so\'m';
        }

        startEl.addEventListener('input', () => {
            if (percentEl.value) calcFromPercent();
            else if (sellEl.value) calcFromSell();
        });
        percentEl.addEventListener('input', calcFromPercent);
        sellEl.addEventListener('input', calcFromSell);
    </script>
@endsection