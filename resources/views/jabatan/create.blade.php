@extends('layouts.admin')

@section('page_title', 'Tambah Jabatan')
@section('page_subtitle', 'Tambah data jabatan baru')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border p-6">

    <form action="{{ route('admin.jabatan.store') }}"
        method="POST">

        @csrf

        @include('jabatan.form')

    </form>

</div>

@endsection