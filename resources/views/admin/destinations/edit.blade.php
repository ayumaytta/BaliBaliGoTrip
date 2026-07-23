@extends('admin.layouts.app')

@section('content')

<h1>Edit Destination</h1>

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

<form
    action="{{ route('destinations.update',$destination->id) }}"
    method="POST">

    @csrf
    @method('PUT')

    <p>

        Nama Destination

        <br>

        <input
            type="text"
            name="name"
            value="{{ old('name',$destination->name) }}"
            style="width:400px;">

    </p>

    <p>

        Deskripsi

        <br>

        <textarea
            name="description"
            rows="6"
            style="width:400px;">{{ old('description',$destination->description) }}</textarea>

    </p>

    <button type="submit">

        Update

    </button>

    <a href="{{ route('destinations.index') }}">

        Kembali

    </a>

</form>

@endsection