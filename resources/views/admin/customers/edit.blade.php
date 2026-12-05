@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Edit Pelanggan')

@section('main')
    @include('admin.customers._form', ['customer' => $customer])
@endsection
