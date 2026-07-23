@extends('admin.layouts.app')

@section('content')

<h1>Destination</h1>

<br>

<a href="{{ route('destinations.create') }}">
    ➕ Tambah Destination
</a>

<br><br>

@if(session('success'))
    <p style="color:green">
        {{ session('success') }}
    </p>
@endif

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Slug</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach($destinations as $destination)

    <tr>

        <td>{{ $loop->iteration }}</td>

        <td>{{ $destination->name }}</td>

        <td>{{ $destination->slug }}</td>

        <td>
            {{ $destination->is_active ? 'Aktif' : 'Nonaktif' }}
        </td>

        <td>

            <a href="{{ route('destinations.edit',$destination->id) }}">
                Edit
            </a>

            |

            <form
                action="{{ route('destinations.destroy',$destination->id) }}"
                method="POST"
                style="display:inline;"
            >

                @csrf
                @method('DELETE')

                <button
                    onclick="return confirm('Hapus destination ini?')">
                    Hapus
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table>

@endsection