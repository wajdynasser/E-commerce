@extends('layouts.admin')
@section('title', 'تعديل العلامة: ' . $brand->name)
@section('content')
    @include('admin.brands._form', [
        'brand' => $brand,
        'action' => route('admin.brands.update', $brand),
        'method' => 'PUT',
    ])
@endsection
