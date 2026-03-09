@extends('layouts.app')

@section('title', 'Ichimlikni tahrirlash')
@section('page-title', 'Ichimlikni tahrirlash')
@section('page-subtitle', $drink->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('drinks.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card" style="max-width: 600px;">
        <form action="{{ route('drinks.update', $drink) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-grid">

                {{-- PHOTO --}}
                <div class="form-group full">
                    <label>Rasm <span class="optional">(ixtiyoriy)</span></label>
                    <div class="photo-upload" onclick="document.getElementById('photoInput').click()">
                        @if($drink->photo)
                            <img id="photoPreview" src="{{ Storage::url($drink->photo) }}" alt="{{ $drink->name }}" />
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
                        @if($drink->photo)
                            <label class="remove-photo">
                                <input type="checkbox" name="remove_photo" value="1" /> Rasmni o'chirish
                            </label>
                        @endif
                        @error('photo') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    {{-- NAME --}}
                    <div class="form-group full">
                        <label>Nomi <span class="req">*</span></label>
                        <input type="text" name="name" value="{{ old('name', $drink->name) }}"
                            placeholder="Masalan: Latte, Cappuccino" />
                        @error('name') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    {{-- CATEGORY --}}
                    <div class="form-group full">
                        <label>Kategoriya <span class="optional">(ixtiyoriy)</span></label>
                        <select name="category_id">
                            <option value="">— Tanlang —</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $drink->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    {{-- TYPE --}}
                    <div class="form-group full">
                        <label>Turi <span class="req">*</span></label>
                        <div class="type-options">
                            @foreach(['kofe' => '☕ Kofe', 'choy' => '🍵 Choy', 'moxito' => '🧃 Moxito / Salqin', 'boshqa' => '🥤 Boshqa'] as $val => $label)
                                <label class="type-option">
                                    <input type="radio" name="type" value="{{ $val }}" {{ old('type', $drink->type) == $val ? 'checked' : '' }} />
                                    <span>{{ $label }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('type') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    {{-- SIZE & PRICE --}}
                    <div class="form-group">
                        <label>Hajmi (ml) <span class="req">*</span></label>
                        <input type="number" name="size" value="{{ old('size', $drink->size) }}" placeholder="250" min="0"
                            step="0.1" />
                        @error('size') <span class="form-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group">
                        <label>Narxi (so'm) <span class="req">*</span></label>
                        <input type="number" name="price" value="{{ old('price', $drink->price) }}" placeholder="0"
                            min="0" />
                        @error('price') <span class="form-error">{{ $message }}</span> @enderror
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
    </script>
@endsection