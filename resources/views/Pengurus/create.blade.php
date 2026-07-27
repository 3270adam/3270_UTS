@extends('layouts.admin')

@section('page_title', 'Tambah Pengurus')
@section('page_subtitle', 'Tambah data pengurus baru')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border p-6">

    <form
        action="{{ route('admin.pengurus.store') }}"
        method="POST">

        @csrf

        @include('pengurus.form')

    </form>

</div>

@endsection