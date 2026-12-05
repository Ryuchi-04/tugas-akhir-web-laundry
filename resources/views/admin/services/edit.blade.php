@extends('layouts.app')

@section('title', 'Edit Layanan')
@section('page_title', 'Edit Layanan')

@section('main')
    @include('admin.services._form', ['service' => $service])
@endsection
