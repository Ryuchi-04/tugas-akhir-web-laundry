@extends('layouts.app')

@section('title', 'Tambah Layanan')
@section('page_title', 'Tambah Layanan')

@section('main')
    @include('admin.services._form', ['service' => $service])
@endsection
