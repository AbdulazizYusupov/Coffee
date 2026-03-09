@extends('layouts.app')

@section('title', 'Qo\'shimchani tahrirlash')
@section('page-title', 'Qo\'shimchani tahrirlash')
@section('page-subtitle', $addition->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('additions.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card" style="max-width: 560px;">
        <form action="{{ route('additions.update', $addition) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">

                <div class="form-group full">
                    <label>Nomi <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $addition->name) }}"
                        placeholder="Masalan: Vanilla sirop, Oat milk" />
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group full">
                    <label>Narxi <span class="req">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $addition->price) }}" min="0"
                        placeholder="5000" />
                    @error('price') <span class="form-error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">✓ Saqlash</button>
                <a href="{{ route('additions.index') }}" class="btn-secondary">Bekor qilish</a>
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
    </style>
@endsection