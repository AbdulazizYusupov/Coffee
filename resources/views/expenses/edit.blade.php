@extends('layouts.app')

@section('title', 'Xarajatni tahrirlash')
@section('page-title', 'Xarajatni tahrirlash')
@section('page-subtitle', $expense->name)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('expenses.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card" style="max-width: 560px;">
        <form action="{{ route('expenses.update', $expense) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-grid">

                <div class="form-group full">
                    <label>Nomi <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $expense->name) }}"
                        placeholder="Masalan: Elektr, Ijara, Xomashyo" />
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Miqdor <span class="optional">(ixtiyoriy)</span></label>
                    <input type="number" name="amount" value="{{ old('amount', $expense->amount) }}" placeholder="0" min="0"
                        step="0.01" />
                    @error('amount') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label>Narxi (so'm) <span class="req">*</span></label>
                    <input type="number" name="price" value="{{ old('price', $expense->price) }}" placeholder="0" min="0" />
                    @error('price') <span class="form-error">{{ $message }}</span> @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">✓ Saqlash</button>
                <a href="{{ route('expenses.index') }}" class="btn-secondary">Bekor qilish</a>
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