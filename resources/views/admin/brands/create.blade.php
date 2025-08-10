@extends('layouts.admin')
@section('title', 'إضافة علامة تجارية جديدة')
@section('content')
    @include('admin.brands._form', [
        'brand' => null,
        'action' => route('admin.brands.store'),
        'method' => 'POST',
    ])
@endsection
