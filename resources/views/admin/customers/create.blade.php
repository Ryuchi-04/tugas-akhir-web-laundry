@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan')

@section('main')
    @include('admin.customers._form', ['customer' => $customer])
@endsection
