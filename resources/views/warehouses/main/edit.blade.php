@extends('layouts.app')

@section('title', 'Mahsulotni tahrirlash')
@section('page-title', 'Mahsulotni tahrirlash')
@section('page-subtitle', $mainWarehouse->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('main-warehouse.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card" style="max-width: 560px;">
        <form action="{{ route('main-warehouse.update', $mainWarehouse) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">

                <div class="form-group full">
                    <label>Nomi <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $mainWarehouse->name) }}"
                        placeholder="Masalan: Stakan, Sut, Un" />
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>O'lchov birligi <span class="req">*</span></label>
                    <select name="unit">
                        @foreach(['dona', 'kg', 'litr', 'blok', 'paket', 'qop', 'metr', 'gramm'] as $unit)
                            <option value="{{ $unit }}" {{ old('unit', $mainWarehouse->unit) == $unit ? 'selected' : '' }}>
                                {{ $unit }}
                            </option>
                        @endforeach
                    </select>
                    @error('unit') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>O'lchami <span class="optional">(ixtiyoriy)</span></label>
                    <input type="number" name="size" value="{{ old('size', $mainWarehouse->size) }}"
                        placeholder="Masalan: 0.3" min="0" step="0.01" />
                    @error('size') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Turi <span class="optional">(ixtiyoriy)</span></label>
                    <div class="type-options">
                        <label class="type-option">
                            <input type="radio" name="type" value="" {{ old('type', $mainWarehouse->type) == '' ? 'checked' : '' }} />
                            <span>🚫 Belgilanmagan</span>
                        </label>
                        @foreach(['kofe' => '☕ Kofe', 'choy' => '🍵 Choy', 'moxito' => '🧃 Moxito / Salqin', 'boshqa' => '🥤 Boshqa'] as $val => $label)
                            <label class="type-option">
                                <input type="radio" name="type" value="{{ $val }}" {{ old('type', $mainWarehouse->type) == $val ? 'checked' : '' }} />
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('type') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Miqdor <span class="req">*</span></label>
                    <input type="number" name="amount" value="{{ old('amount', $mainWarehouse->amount) }}" placeholder="0"
                        min="0" />
                    @error('amount') <span class="form-error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">✓ Saqlash</button>
                <a href="{{ route('main-warehouse.index') }}" class="btn-secondary">Bekor qilish</a>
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

        .type-options {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .type-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: var(--cream);
            border: 1.5px solid #e8ddd5;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--coffee-dark);
            transition: all 0.2s;
        }

        .type-option:hover {
            border-color: var(--coffee-warm);
        }

        .type-option input[type="radio"] {
            display: none;
        }

        .type-option:has(input:checked) {
            background: rgba(192, 120, 80, 0.12);
            border-color: var(--coffee-warm);
            color: var(--coffee-warm);
        }
    </style>
@endsection