@extends('layouts.app')

@section('title', 'Ichimlikni tahrirlash')
@section('page-title', 'Ichimlikni tahrirlash')
@section('page-subtitle', $drink->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('drinks.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card">
        <form action="{{ route('drinks.update', $drink) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="form-grid">

                {{-- PHOTO --}}
                <div class="form-group full">
                    <label>Rasm <span class="optional">(ixtiyoriy)</span></label>
                    <div class="photo-upload" onclick="document.getElementById('photoInput').click()">
                        @if($drink->photo)
                            <img id="photoPreview" src="{{ Storage::url($drink->photo) }}" alt="{{ $drink->name }}" />
                            <div id="photoPlaceholder"
                                style="display:none;flex-direction:column;align-items:center;gap:6px;color:var(--text-muted);font-size:13px">
                                <span style="font-size:32px">📷</span><span>Rasm tanlash</span></div>
                        @else
                            <img id="photoPreview" src="" style="display:none" />
                            <div id="photoPlaceholder"
                                style="display:flex;flex-direction:column;align-items:center;gap:6px;color:var(--text-muted);font-size:13px">
                                <span style="font-size:32px">📷</span><span>Rasm tanlash</span></div>
                        @endif
                    </div>
                    <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none"
                        onchange="previewPhoto(this)" />
                    @if($drink->photo)
                        <label class="remove-photo"><input type="checkbox" name="remove_photo" value="1" /> Rasmni
                            o'chirish</label>
                    @endif
                    @error('photo') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Nomi <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $drink->name) }}" placeholder="Masalan: Latte" />
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Turi <span class="req">*</span></label>
                    <div class="type-options">
                        @foreach(['kofe' => '☕ Kofe', 'choy' => '🍵 Choy', 'moxito' => '🧃 Moxito', 'boshqa' => '🥤 Boshqa'] as $val => $label)
                            <label class="type-option">
                                <input type="radio" name="type" value="{{ $val }}" {{ old('type', $drink->type) == $val ? 'checked' : '' }} />
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('type') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Kategoriya</label>
                    <select name="category_id">
                        <option value="">— Tanlang —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $drink->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- SIZES --}}
                <div class="form-group full">
                    <label>Razmerlar va narxlar <span class="req">*</span></label>
                    <div class="sizes-editor">
                        @php
                            $sizeDefs = ['S' => ['ml' => 200, 'label' => 'S — 200ml'], 'M' => ['ml' => 300, 'label' => 'M — 300ml'], 'L' => ['ml' => 400, 'label' => 'L — 400ml']];
                            $existingSizes = $drink->sizes->keyBy('label');
                            $oldSizes = old('sizes');
                        @endphp
                        @foreach($sizeDefs as $key => $def)
                            @php
                                $existing = $existingSizes->get($key);
                                $oldEntry = $oldSizes ? collect($oldSizes)->firstWhere('label', $key) : null;
                                $price = $oldEntry ? $oldEntry['price'] : ($existing ? $existing->price : '');
                                $isChecked = $oldSizes ? !!$oldEntry : !!$existing;
                                $idx = array_search($key, array_keys($sizeDefs));
                            @endphp
                            <div class="size-row" id="sizeRow{{ $key }}">
                                <label class="size-toggle">
                                    <input type="checkbox" class="size-check" data-key="{{ $key }}"
                                        onchange="toggleSize('{{ $key }}')" {{ $isChecked ? 'checked' : '' }} />
                                    <div class="size-badge">{{ $key }}</div>
                                    <span class="size-def-label">{{ $def['label'] }}</span>
                                </label>
                                <div class="size-price-wrap" id="sizePriceWrap{{ $key }}"
                                    style="{{ $isChecked ? '' : 'display:none' }}">
                                    <input type="hidden" name="sizes[{{ $idx }}][label]" value="{{ $key }}" />
                                    <input type="number" name="sizes[{{ $idx }}][price]" value="{{ $price }}"
                                        placeholder="Narx (so'm)" min="0" class="size-price-input" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('sizes') <span class="form-error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">✓ Saqlash</button>
                <a href="{{ route('drinks.index') }}" class="btn-secondary">Bekor qilish</a>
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

        .photo-upload {
            width: 140px;
            height: 140px;
            border: 2px dashed #e8ddd5;
            border-radius: 14px;
            cursor: pointer;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--cream);
            transition: border-color 0.2s;
        }

        .photo-upload:hover {
            border-color: var(--coffee-warm);
        }

        .photo-upload img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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

        .type-options {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .type-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 14px;
            background: var(--cream);
            border: 1.5px solid #e8ddd5;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .type-option:has(input:checked) {
            background: rgba(192, 120, 80, 0.12);
            border-color: var(--coffee-warm);
            color: var(--coffee-warm);
        }

        .type-option input {
            display: none;
        }

        .sizes-editor {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .size-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 16px;
            background: var(--cream);
            border: 1.5px solid #e8ddd5;
            border-radius: 12px;
            transition: border-color 0.2s;
        }

        .size-row:has(.size-check:checked) {
            border-color: var(--coffee-warm);
            background: rgba(192, 120, 80, 0.06);
        }

        .size-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .size-toggle input[type="checkbox"] {
            display: none;
        }

        .size-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: 700;
            border: 2px solid #e8ddd5;
            color: var(--text-muted);
            transition: all 0.2s;
        }

        .size-row:has(.size-check:checked) .size-badge {
            background: var(--coffee-warm);
            border-color: var(--coffee-warm);
            color: white;
        }

        .size-def-label {
            font-size: 13px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .size-price-wrap {
            margin-left: auto;
        }

        .size-price-input {
            padding: 8px 12px;
            border: 1.5px solid #e8ddd5;
            border-radius: 10px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            width: 160px;
            outline: none;
            background: white;
        }

        .size-price-input:focus {
            border-color: var(--coffee-warm);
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
        function toggleSize(key) {
            const wrap = document.getElementById('sizePriceWrap' + key);
            const checked = document.querySelector(`[data-key="${key}"]`).checked;
            wrap.style.display = checked ? 'block' : 'none';
            if (!checked) wrap.querySelector('input[type="number"]').value = '';
        }
    </script>
@endsection