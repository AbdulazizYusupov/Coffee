@extends('layouts.app')

@section('title', 'Foydalanuvchini tahrirlash')
@section('page-title', 'Foydalanuvchini tahrirlash')
@section('page-subtitle', $user->name . ' ' . $user->surname)

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">← Orqaga</a>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-grid">

                {{-- Ism --}}
                <div class="form-group">
                    <label>Ism <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Ism kiriting" />
                    @error('name') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Familiya --}}
                <div class="form-group">
                    <label>Familiya</label>
                    <input type="text" name="surname" value="{{ old('surname', $user->surname) }}"
                        placeholder="Familiya kiriting" />
                    @error('surname') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Username --}}
                <div class="form-group">
                    <label>Username <span class="req">*</span></label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}"
                        placeholder="username" />
                    @error('username') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Telefon --}}
                <div class="form-group">
                    <label>Telefon <span class="req">*</span></label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+998901234567" />
                    @error('phone') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Yangi parol --}}
                <div class="form-group">
                    <label>Yangi parol <span class="optional">(ixtiyoriy)</span></label>
                    <input type="password" name="password" placeholder="O'zgartirmasangiz bo'sh qoldiring" />
                    @error('password') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Rol --}}
                <div class="form-group">
                    <label>Rol <span class="req">*</span></label>
                    <select name="role">
                        <option value="">— Tanlang —</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}" {{ old('role', $user->getRoleNames()->first()) == $role->name ? 'selected' : '' }}>
                                {{ ucfirst($role->name) }}
                            </option>
                        @endforeach
                    </select>
                    @error('role') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Tug'ilgan sana --}}
                <div class="form-group">
                    <label>Tug'ilgan sana</label>
                    <input type="date" name="date_of_birth"
                        value="{{ old('date_of_birth', $user->date_of_birth?->format('Y-m-d')) }}" />
                    @error('date_of_birth') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Jinsi --}}
                <div class="form-group">
                    <label>Jinsi</label>
                    <select name="gender">
                        <option value="">— Tanlang —</option>
                        <option value="male" {{ old('gender', $user->gender) == 'male' ? 'selected' : '' }}>Erkak</option>
                        <option value="female" {{ old('gender', $user->gender) == 'female' ? 'selected' : '' }}>Ayol</option>
                    </select>
                    @error('gender') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Shahar --}}
                <div class="form-group">
                    <label>Shahar</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="Toshkent" />
                    @error('city') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Viloyat --}}
                <div class="form-group">
                    <label>Viloyat</label>
                    <input type="text" name="region" value="{{ old('region', $user->region) }}"
                        placeholder="Toshkent viloyati" />
                    @error('region') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Holat --}}
                <div class="form-group full">
                    <label>Holat</label>
                    <div class="toggle-group">
                        <label class="toggle">
                            <input type="hidden" name="status" value="0" />
                            <input type="checkbox" name="status" value="1" {{ old('status', $user->status) ? 'checked' : '' }} />
                            <span class="toggle-slider"></span>
                            <span class="toggle-label">Faol</span>
                        </label>
                    </div>
                </div>

                {{-- Manzil --}}
                <div class="form-group full">
                    <label>Manzil</label>
                    <textarea name="address" placeholder="To'liq manzil">{{ old('address', $user->address) }}</textarea>
                    @error('address') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Foto --}}
                <div class="form-group full">
                    <label>Foto</label>
                    <div class="photo-upload" id="photoUpload">
                        <input type="file" name="photo" id="photoInput" accept="image/*" onchange="previewPhoto(this)" />
                        <div class="photo-placeholder" id="photoPlaceholder"
                            style="{{ $user->photo ? 'display:none' : '' }}">
                            <span class="photo-icon">📷</span>
                            <span>Rasm yuklash uchun bosing</span>
                            <span class="photo-hint">JPG, PNG — max 2MB</span>
                        </div>
                        <img id="photoPreview" src="{{ $user->photo ? asset('storage/' . $user->photo) : '' }}"
                            alt="Preview" style="{{ $user->photo ? '' : 'display:none' }}" />
                    </div>
                    @error('photo') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                {{-- Permissions --}}
                <div class="form-group full">
                    <label>Qo'shimcha ruxsatlar <span class="optional">(ixtiyoriy)</span></label>
                    <p class="perm-hint">Rol orqali berilgan ruxsatlardan tashqari individual ruxsatlar</p>

                    {{-- Rol permissionlarini ko'rsatish --}}
                    @php $rolePerms = $user->getPermissionsViaRoles()->pluck('name')->toArray(); @endphp
                    @if(count($rolePerms))
                        <div class="role-perms-info">
                            <span class="role-perms-title">🔑 Rol orqali berilgan ruxsatlar:</span>
                            <div class="role-perms-list">
                                @foreach($rolePerms as $rp)
                                    <span class="badge badge-blue">{{ $rp }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="perm-grid">
                        @foreach($permissions as $group => $groupPerms)
                            <div class="perm-group">
                                <div class="perm-group-header">
                                    <label class="perm-group-label">
                                        <input type="checkbox" class="group-check" data-group="{{ $group }}"
                                            onchange="toggleGroup(this)" />
                                        <span>{{ ucfirst($group) }}</span>
                                    </label>
                                </div>
                                <div class="perm-items">
                                    @foreach($groupPerms as $perm)
                                        <label class="perm-item">
                                            <input type="checkbox" name="permissions[]" value="{{ $perm->name }}"
                                                class="perm-check perm-{{ $group }}" {{ in_array($perm->name, old('permissions', $userPermissions)) ? 'checked' : '' }} />
                                            <span>
                                                {{ ucfirst(explode('.', $perm->name)[1]) }}
                                                @if(in_array($perm->name, $rolePerms))
                                                    <span class="via-role">(rol)</span>
                                                @endif
                                            </span>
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

        .perm-hint {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 14px;
            margin-top: -4px;
        }

        .role-perms-info {
            background: #eaf3fb;
            border: 1px solid #aed6f1;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 16px;
        }

        .role-perms-title {
            font-size: 12px;
            font-weight: 500;
            color: #2980b9;
            display: block;
            margin-bottom: 8px;
        }

        .role-perms-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .via-role {
            font-size: 10px;
            color: var(--text-muted);
            font-style: italic;
        }

        .perm-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .perm-group {
            background: var(--cream);
            border: 1px solid #e8ddd5;
            border-radius: 12px;
            overflow: hidden;
        }

        .perm-group-header {
            padding: 10px 14px;
            background: #ede3d8;
            border-bottom: 1px solid #e8ddd5;
        }

        .perm-group-label {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .perm-group-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--coffee-warm);
            cursor: pointer;
        }

        .perm-items {
            padding: 10px 14px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .perm-item {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 13px;
            color: var(--coffee-dark);
        }

        .perm-item input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: var(--coffee-warm);
            cursor: pointer;
        }

        .photo-upload {
            position: relative;
            border: 2px dashed #e8ddd5;
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s;
            background: var(--cream);
            overflow: hidden;
        }

        .photo-upload:hover {
            border-color: var(--coffee-warm);
        }

        .photo-upload input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
            border: none;
            padding: 0;
            background: none;
        }

        .photo-placeholder {
            display: flex;
            flex-direction: column;
            gap: 6px;
            align-items: center;
            pointer-events: none;
        }

        .photo-icon {
            font-size: 32px;
        }

        .photo-placeholder span {
            font-size: 14px;
            color: var(--text-muted);
        }

        .photo-hint {
            font-size: 12px !important;
        }

        #photoPreview {
            width: 120px;
            height: 120px;
            border-radius: 12px;
            object-fit: cover;
            margin: 0 auto;
            display: block;
        }

        .toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            cursor: pointer;
        }

        .toggle input[type="checkbox"] {
            display: none;
        }

        .toggle-slider {
            width: 48px;
            height: 26px;
            background: #ddd;
            border-radius: 13px;
            position: relative;
            transition: background 0.2s;
            flex-shrink: 0;
        }

        .toggle-slider::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            background: white;
            border-radius: 50%;
            top: 3px;
            left: 3px;
            transition: transform 0.2s;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.2);
        }

        .toggle input:checked~.toggle-slider {
            background: var(--coffee-warm);
        }

        .toggle input:checked~.toggle-slider::after {
            transform: translateX(22px);
        }

        .toggle-label {
            font-size: 14px;
            color: var(--coffee-dark);
        }

        @media (max-width: 768px) {
            .perm-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .perm-grid {
                grid-template-columns: 1fr;
            }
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

        function toggleGroup(groupCheckbox) {
            const group = groupCheckbox.dataset.group;
            document.querySelectorAll(`.perm-${group}`).forEach(cb => {
                cb.checked = groupCheckbox.checked;
            });
        }

        document.querySelectorAll('.perm-check').forEach(cb => {
            cb.addEventListener('change', () => {
                const group = cb.classList[1].replace('perm-', '');
                const all = document.querySelectorAll(`.perm-${group}`);
                const checked = document.querySelectorAll(`.perm-${group}:checked`);
                const groupCb = document.querySelector(`[data-group="${group}"]`);
                if (groupCb) groupCb.checked = all.length === checked.length;
            });
        });

        // Sahifa yuklananda guruh checkboxlarini to'g'ri holatga keltirish
        document.querySelectorAll('.group-check').forEach(groupCb => {
            const group = groupCb.dataset.group;
            const all = document.querySelectorAll(`.perm-${group}`);
            const checked = document.querySelectorAll(`.perm-${group}:checked`);
            groupCb.checked = all.length > 0 && all.length === checked.length;
        });
    </script>
@endsection