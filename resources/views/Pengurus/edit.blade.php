@extends('layouts.admin')

@section('page_title', 'Edit Pengurus')
@section('page_subtitle', 'Perbarui data pengurus')

@section('content')

<div class="bg-white rounded-2xl shadow-sm border p-6">

    <form
        action="{{ route('admin.pengurus.update',$pengurus) }}"
        method="POST">

        @csrf
        @method('PUT')

        @include('pengurus.form')

    </form>

</div>

@endsection