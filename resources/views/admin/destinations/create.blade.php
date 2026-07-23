@extends('admin.layouts.app')

@section('content')

<h1>Tambah Destination</h1>

<hr><br>

@if ($errors->any())

<div style="color:red;">

    <ul>

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form action="{{ route('destinations.store') }}" method="POST">

    @csrf

    <p>

        Nama Destination

        <br>

        <input
            type="text"
            name="name"
            value="{{ old('name') }}"
            style="width:400px;">

    </p>

    <p>

        Deskripsi

        <br>

        <textarea
            name="description"
            rows="6"
            style="width:400px;">{{ old('description') }}</textarea>

    </p>

    <button type="submit">

        Simpan

    </button>

    <a href="{{ route('destinations.index') }}">

        Kembali

    </a>

</form>

@endsection