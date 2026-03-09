@extends('layouts.app')

@section('title', 'Foydalanuvchilar')
@section('page-title', 'Foydalanuvchilar')
@section('page-subtitle', 'Tizim foydalanuvchilari')

@section('content')

    <div class="section-header">
        <div></div>
        <a href="{{ route('admin.users.create') }}" class="btn-primary">+ Yangi foydalanuvchi</a>
    </div>

    {{-- Search --}}
    <div class="search-bar">
        <form method="GET" action="{{ route('admin.users.index') }}">
            <input type="text" name="search" placeholder="🔍  Ism, username yoki telefon bo'yicha qidirish..."
                value="{{ request('search') }}" />
            @if(request('search'))
                <a href="{{ route('admin.users.index') }}" class="clear-search">✕</a>
            @endif
        </form>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Foydalanuvchi</th>
                        <th>Username</th>
                        <th>Telefon</th>
                        <th>Rol</th>
                        <th>Holat</th>
                        <th>Amallar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-ava">
                                        @if($user->photo)
                                            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}" />
                                        @else
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <div>
                                        <div class="user-fullname">{{ $user->name }} {{ $user->surname }}</div>
                                        <div class="user-sub">{{ $user->city ?? '—' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="username-cell">@<span>{{ $user->username }}</span></span></td>
                            <td>{{ $user->phone }}</td>
                            <td>
                                @foreach($user->getRoleNames() as $role)
                                    <span class="badge {{ $role === 'admin' ? 'badge-orange' : 'badge-blue' }}">
                                        {{ ucfirst($role) }}
                                    </span>
                                @endforeach
                            </td>
                            <td>
                                <span class="badge {{ $user->status ? 'badge-green' : 'badge-red' }}">
                                    {{ $user->status ? 'Faol' : 'Nofaol' }}
                                </span>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn-icon btn-icon-edit"
                                        title="Tahrir">
                                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                        </svg>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                        onsubmit="return confirm('O\'chirishni tasdiqlaysizmi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-icon btn-icon-delete" title="O'chirish">
                                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="3 6 5 6 21 6" />
                                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                <path d="M10 11v6" />
                                                <path d="M14 11v6" />
                                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-row">Foydalanuvchilar topilmadi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Pagination --}}
    @if($users->hasPages())
        <div class="pagination">
            {{ $users->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    @endif

@endsection

@section('styles')
    <style>
        .search-bar {
            margin-bottom: 16px;
            position: relative;
        }

        .search-bar form {
            position: relative;
        }

        .search-bar input {
            width: 100%;
            padding: 11px 18px;
            padding-right: 40px;
            background: white;
            border: 1.5px solid #e8ddd5;
            border-radius: 12px;
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            color: var(--coffee-dark);
            outline: none;
            transition: border-color 0.2s;
        }

        .search-bar input:focus {
            border-color: var(--coffee-warm);
        }

        .clear-search {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
        }

        .username-cell {
            font-size: 13px;
            color: var(--text-muted);
            font-family: monospace;
        }

        .username-cell span {
            color: var(--coffee-mid);
            font-weight: 500;
        }

        .user-cell {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .user-ava {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--coffee-mid), var(--coffee-warm));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            font-weight: 600;
            overflow: hidden;
        }

        .user-ava img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-fullname {
            font-size: 14px;
            font-weight: 500;
            color: var(--coffee-dark);
        }

        .user-sub {
            font-size: 12px;
            color: var(--text-muted);
        }

        .empty-row {
            text-align: center;
            color: var(--text-muted);
            padding: 40px !important;
        }

        /* Icon buttons */
        .btn-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-icon-edit {
            background: #eaf3fb;
            color: #2980b9;
        }

        .btn-icon-edit:hover {
            background: #2980b9;
            color: white;
        }

        .btn-icon-delete {
            background: #fdf0ee;
            color: #e74c3c;
        }

        .btn-icon-delete:hover {
            background: #e74c3c;
            color: white;
        }
    </style>
@endsection