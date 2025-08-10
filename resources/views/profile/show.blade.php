@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg">
                    <div class="card-header bg-primary text-white py-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="mb-0">
                                <i class="bi bi-person-circle me-2"></i> الملف الشخصي
                            </h4>
                            <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">
                                <i class="bi bi-pencil me-1"></i> تعديل الملف الشخصي
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="row">

                            <!-- Profile Image Column -->
                            <div class="col-md-4 text-center mb-4 mb-md-0">
                                <div class="position-relative d-inline-block">
                                    <img src="{{$user->profile_image_url}}"
                                        class="rounded-circle shadow border border-white" width="180" height="180"
                                        alt="صورة المستخدم">

                                    <span
                                        class="position-absolute bottom-0 end-0 bg-{{ $user->isAdmin() ? 'success' : 'info' }} text-white rounded-circle p-2 border border-3 border-white">
                                        <i class="bi bi-{{ $user->isAdmin() ? 'shield-shaded' : 'person' }}"></i>
                                    </span>
                                </div>

                                <h3 class="mt-4 mb-1">{{ $user->first_name }} {{ $user->last_name }}</h3>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-envelope me-2"></i>{{ $user->email }}
                                </p>

                                <div class="d-flex justify-content-center gap-2 mt-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary py-2 px-3">
                                        <i class="bi bi-calendar me-1"></i>
                                        مسجل منذ {{ $user->created_at->diffForHumans() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Profile Details Column -->
                            <div class="col-md-8">
                                <div class="card border-0 shadow-sm mb-4">
                                    <div class="card-header bg-light py-2">
                                        <h5 class="mb-0">
                                            <i class="bi bi-info-circle me-2"></i> معلومات الحساب
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light p-2 rounded me-3">
                                                        <i class="bi bi-person-badge fs-4 text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted mb-0">الاسم الأول</p>
                                                        <p class="mb-0 fs-5 fw-medium">{{ $user->first_name }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light p-2 rounded me-3">
                                                        <i class="bi bi-person-vcard fs-4 text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted mb-0">الاسم الأخير</p>
                                                        <p class="mb-0 fs-5 fw-medium">{{ $user->last_name }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light p-2 rounded me-3">
                                                        <i class="bi bi-envelope fs-4 text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted mb-0">البريد الإلكتروني</p>
                                                        <p class="mb-0 fs-5 fw-medium">{{ $user->email }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light p-2 rounded me-3">
                                                        <i class="bi bi-shield-check fs-4 text-primary"></i>
                                                    </div>
                                                    <div>
                                                        <p class="text-muted mb-0">نوع الحساب</p>
                                                        <p class="mb-0 fs-5 fw-medium">
                                                            <span
                                                                class="badge bg-{{ $user->isAdmin() ? 'success' : 'info' }} bg-opacity-10 text-{{ $user->isAdmin() ? 'success' : 'info' }} py-2">
                                                                {{ $user->isAdmin() ? 'مدير' : 'مستخدم' }}
                                                            </span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-light py-2">
                                        <h5 class="mb-0">
                                            <i class="bi bi-clock-history me-2"></i> نشاط الحساب
                                        </h5>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group list-group-flush">
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                                                <div>
                                                    <i class="bi bi-calendar-plus me-2 text-muted"></i>
                                                    تاريخ التسجيل
                                                </div>
                                                <span class="fw-medium">{{ $user->created_at->format('Y-m-d') }}</span>
                                            </li>
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                                                <div>
                                                    <i class="bi bi-arrow-repeat me-2 text-muted"></i>
                                                    آخر تحديث
                                                </div>
                                                <span class="fw-medium">{{ $user->updated_at->format('Y-m-d') }}</span>
                                            </li>
                                            <li
                                                class="list-group-item d-flex justify-content-between align-items-center border-0 py-2">
                                                <div>
                                                    <i class="bi bi-check-circle me-2 text-muted"></i>
                                                    حالة الحساب
                                                </div>
                                                <span class="badge bg-success bg-opacity-10 text-success py-2">
                                                    نشط <i class="bi bi-check-lg ms-1"></i>
                                                </span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
