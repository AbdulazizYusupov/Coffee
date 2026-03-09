@extends('layouts.app')

@section('title', 'Kategoriyani tahrirlash')
@section('page-title', 'Kategoriyani tahrirlash')
@section('page-subtitle', $category->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('categories.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card" style="max-width: 480px;">
        <form action="{{ route('categories.update', $category) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">

                <div class="form-group full">
                    <label>Nomi <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}"
                        placeholder="Masalan: Goryachiy, Xolodniy, Kofe" />
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Holat</label>
                    <div class="status-toggle">
                        <label class="toggle-option">
                            <input type="radio" name="status" value="1" {{ old('status', $category->status ? '1' : '0') == '1' ? 'checked' : '' }} />
                            <span>✅ Faol</span>
                        </label>
                        <label class="toggle-option">
                            <input type="radio" name="status" value="0" {{ old('status', $category->status ? '1' : '0') == '0' ? 'checked' : '' }} />
                            <span>❌ Nofaol</span>
                        </label>
                    </div>
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">✓ Saqlash</button>
                <a href="{{ route('categories.index') }}" class="btn-secondary">Bekor qilish</a>
            </div>
        </form>
    </div>

@endsection

@section('styles')
    <style>
        .req {
            color: #e74c3c;
        }

        .status-toggle {
            display: flex;
            gap: 8px;
        }

        .toggle-option {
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

        .toggle-option:hover {
            border-color: var(--coffee-warm);
        }

        .toggle-option input[type="radio"] {
            display: none;
        }

        .toggle-option:has(input:checked) {
            background: rgba(192, 120, 80, 0.12);
            border-color: var(--coffee-warm);
            color: var(--coffee-warm);
        }
    </style>
@endsection