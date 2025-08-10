@extends('layouts.admin')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">سلة المحذوفات - المستخدمين</h1>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> رجوع
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                @if ($users->count())
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>الصورة</th>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الدور</th>
                                    {{-- <th>الصلاحيات</th> --}}
                                    <th>تاريخ الحذف</th>
                                    <th width="200">الخيارات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    @php
                                        $role = $user->role?->name ?? 'user';
                                        $label = match ($role) {
                                            'super_admin' => 'مشرف عام',
                                            'admin' => 'مدير',
                                            default => 'مستخدم',
                                        };
                                        $badge = match ($role) {
                                            'super_admin' => 'danger',
                                            'admin' => 'success',
                                            default => 'secondary',
                                        };

                                        // $customPermissions = $user->permissions ?? [];
                                        // $rolePermissions = $user->role?->permissions->pluck('name')->toArray() ?? [];
                                        // $allPermissions = array_unique(
                                        //     array_merge($customPermissions, $rolePermissions),
                                        // );
                                    @endphp
                                    <tr>
                                        <td>
                                            <img src="{{ $user->profile_image_url }}" class="rounded-circle" width="40"
                                                height="40" alt="صورة المستخدم">
                                        </td>
                                        <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            <span class="badge bg-{{ $badge }}">{{ $label }}</span>
                                        </td>
                                        {{-- <td>
                                            @if (count($allPermissions))
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach ($user->permissions as $perm)
                                                        <span
                                                            class="badge bg-light text-dark border">{{ $perm }}</span>
                                                    @endforeach

                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td> --}}
                                        <td>{{ $user->deleted_at->translatedFormat('Y-m-d') }}</td>
                                        <td>
                                            @if (auth()->user()->hasPermission('restore_users'))
                                                <form method="POST" action="{{ route('admin.users.restore', $user->id) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        <i class="bi bi-arrow-counterclockwise"></i> استعادة
                                                    </button>
                                                </form>
                                            @endif

                                            @if (auth()->user()->hasPermission('force_delete_users') && $user->id !== auth()->id())
                                                <form method="POST"
                                                    action="{{ route('admin.users.forceDelete', $user->id) }}"
                                                    class="d-inline"
                                                    onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم نهائيًا؟');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i> حذف نهائي
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $users->links() }}
                    </div>
                @else
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-trash3 fs-1 d-block mb-3"></i>
                        لا يوجد مستخدمين محذوفين حاليًا.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
