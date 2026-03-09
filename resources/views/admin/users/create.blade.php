@extends('layouts.app')

@section('title', 'Yangi foydalanuvchi')
@section('page-title', 'Yangi foydalanuvchi')
@section('page-subtitle', 'Tizimga yangi foydalanuvchi qo\'shish')

@section('content')

<div class="section-header">
    <div></div>
    <a href="{{ route('admin.users.index') }}" class="btn-secondary">← Orqaga</a>
</div>

<div class="form-card">
    <form action="{{ route('admin.users.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-grid">

            {{-- Ism --}}
            <div class="form-group">
                <label>Ism <span class="req">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Ism kiriting"/>
                @error('name') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Familiya --}}
            <div class="form-group">
                <label>Familiya</label>
                <input type="text" name="surname" value="{{ old('surname') }}" placeholder="Familiya kiriting"/>
                @error('surname') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Username --}}
            <div class="form-group">
                <label>Username <span class="req">*</span></label>
                <input type="text" name="username" value="{{ old('username') }}" placeholder="username"/>
                @error('username') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Telefon --}}
            <div class="form-group">
                <label>Telefon <span class="req">*</span></label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="+998901234567"/>
                @error('phone') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Parol --}}
            <div class="form-group">
                <label>Parol <span class="req">*</span></label>
                <input type="password" name="password" placeholder="Kamida 6 ta belgi"/>
                @error('password') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Rol --}}
            <div class="form-group">
                <label>Rol <span class="req">*</span></label>
                <select name="role">
                    <option value="">— Tanlang —</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                            {{ ucfirst($role->name) }}
                        </option>
                    @endforeach
                </select>
                @error('role') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Tug'ilgan sana --}}
            <div class="form-group">
                <label>Tug'ilgan sana</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"/>
                @error('date_of_birth') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Jinsi --}}
            <div class="form-group">
                <label>Jinsi</label>
                <select name="gender">
                    <option value="">— Tanlang —</option>
                    <option value="male"   {{ old('gender') == 'male'   ? 'selected' : '' }}>Erkak</option>
                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Ayol</option>
                </select>
                @error('gender') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Shahar --}}
            <div class="form-group">
                <label>Shahar</label>
                <input type="text" name="city" value="{{ old('city') }}" placeholder="Toshkent"/>
                @error('city') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Viloyat --}}
            <div class="form-group">
                <label>Viloyat</label>
                <input type="text" name="region" value="{{ old('region') }}" placeholder="Toshkent viloyati"/>
                @error('region') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Manzil --}}
            <div class="form-group full">
                <label>Manzil</label>
                <textarea name="address" placeholder="To'liq manzil">{{ old('address') }}</textarea>
                @error('address') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Foto --}}
            <div class="form-group full">
                <label>Foto</label>
                <div class="photo-upload" id="photoUpload">
                    <input type="file" name="photo" id="photoInput" accept="image/*" onchange="previewPhoto(this)"/>
                    <div class="photo-placeholder" id="photoPlaceholder">
                        <span class="photo-icon">📷</span>
                        <span>Rasm yuklash uchun bosing</span>
                        <span class="photo-hint">JPG, PNG — max 2MB</span>
                    </div>
                    <img id="photoPreview" src="" alt="Preview" style="display:none"/>
                </div>
                @error('photo') <span class="form-error">{{ $message }}</span> @enderror
            </div>

            {{-- Permissions --}}
            <div class="form-group full">
                <label>Qo'shimcha ruxsatlar <span class="optional">(ixtiyoriy)</span></label>
                <p class="perm-hint">Rol orqali berilgan ruxsatlardan tashqari individual ruxsatlar</p>
                <div class="perm-grid">
                    @foreach($permissions as $group => $groupPerms)
                    <div class="perm-group">
                        <div class="perm-group-header">
                            <label class="perm-group-label">
                                <input type="checkbox" class="group-check" data-group="{{ $group }}" onchange="toggleGroup(this)"/>
                                <span>{{ ucfirst($group) }}</span>
                            </label>
                        </div>
                        <div class="perm-items">
                            @foreach($groupPerms as $perm)
                            <label class="perm-item">
                                <input
                                    type="checkbox"
                                    name="permissions[]"
                                    value="{{ $perm->name }}"
                                    class="perm-check perm-{{ $group }}"
                                    {{ in_array($perm->name, old('permissions', [])) ? 'checked' : '' }}
                                />
                                <span>{{ ucfirst(explode('.', $perm->name)[1]) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">✓ Saqlash</button>
            <a href="{{ route('admin.users.index') }}" class="btn-secondary">Bekor qilish</a>
        </div>
    </form>
</div>

@endsection

@section('styles')
<style>
    .req { color: #e74c3c; }
    .optional { font-size: 11px; color: var(--text-muted); font-weight: 300; text-transform: none; letter-spacing: 0; }
    .perm-hint { font-size: 12px; color: var(--text-muted); margin-bottom: 14px; margin-top: -4px; }
    .perm-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .perm-group { background: var(--cream); border: 1px solid #e8ddd5; border-radius: 12px; overflow: hidden; }
    .perm-group-header { padding: 10px 14px; background: #ede3d8; border-bottom: 1px solid #e8ddd5; }
    .perm-group-label { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; font-weight: 500; color: var(--coffee-dark); }
    .perm-group-label input[type="checkbox"] { width: 15px; height: 15px; accent-color: var(--coffee-warm); cursor: pointer; }
    .perm-items { padding: 10px 14px; display: flex; flex-direction: column; gap: 8px; }
    .perm-item { display: flex; align-items: center; gap: 8px; cursor: pointer; font-size: 13px; color: var(--coffee-dark); }
    .perm-item input[type="checkbox"] { width: 15px; height: 15px; accent-color: var(--coffee-warm); cursor: pointer; }
    .photo-upload {
        position: relative; border: 2px dashed #e8ddd5; border-radius: 12px;
        padding: 32px; text-align: center; cursor: pointer;
        transition: border-color 0.2s; background: var(--cream); overflow: hidden;
    }
    .photo-upload:hover { border-color: var(--coffee-warm); }
    .photo-upload input[type="file"] {
        position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        border: none; padding: 0; background: none;
    }
    .photo-placeholder { display: flex; flex-direction: column; gap: 6px; align-items: center; pointer-events: none; }
    .photo-icon { font-size: 32px; }
    .photo-placeholder span { font-size: 14px; color: var(--text-muted); }
    .photo-hint { font-size: 12px !important; }
    #photoPreview { width: 120px; height: 120px; border-radius: 12px; object-fit: cover; margin: 0 auto; display: block; }
    @media (max-width: 768px) { .perm-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .perm-grid { grid-template-columns: 1fr; } }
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

    // Guruhni to'liq tanlash / bekor qilish
    function toggleGroup(groupCheckbox) {
        const group = groupCheckbox.dataset.group;
        document.querySelectorAll(`.perm-${group}`).forEach(cb => {
            cb.checked = groupCheckbox.checked;
        });
    }

    // Agar guruhning barchasi checked bo'lsa — guruh checkboxini ham checked qil
    document.querySelectorAll('.perm-check').forEach(cb => {
        cb.addEventListener('change', () => {
            const group = cb.classList[1].replace('perm-', '');
            const all   = document.querySelectorAll(`.perm-${group}`);
            const checked = document.querySelectorAll(`.perm-${group}:checked`);
            const groupCb = document.querySelector(`[data-group="${group}"]`);
            if (groupCb) groupCb.checked = all.length === checked.length;
        });
    });
</script>
@endsection