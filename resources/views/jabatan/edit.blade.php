@extends('layouts.admin')

@section('page_title', 'Edit Jabatan')
@section('page_subtitle', 'Perbarui data jabatan')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border p-6">

    <form
        action="{{ route('admin.jabatan.update',$jabatan) }}"
        method="POST">

        @csrf
        @method('PUT')

        @include('jabatan.form')

    </form>

</div>

@endsection