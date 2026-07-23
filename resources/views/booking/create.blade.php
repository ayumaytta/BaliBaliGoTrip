<!DOCTYPE html>
<html>
<head>
    <title>Booking - {{ $package->title }}</title>
</head>
<body>

<h1>Booking Tour</h1>

<h2>{{ $package->title }}</h2>

<p>Harga per orang: Rp {{ number_format($package->price) }}</p>

@if ($errors->any())
    <div style="color:red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('booking.store', $package->slug) }}" method="POST">
    @csrf

    <p>
        <label>Nama</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
    </p>

    <p>
        <label>No. HP</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}" required>
    </p>

    <p>
        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}">
    </p>

    <p>
        <label>Negara</label><br>
        <input type="text" name="country" value="{{ old('country') }}">
    </p>

    <p>
        <label>Tanggal Tour</label><br>
        <input type="date" name="tour_date" required>
    </p>

    <p>
        <label>Jumlah Peserta</label><br>
        <input type="number" name="participants" value="1" min="1" required>
    </p>

    <p>
        <label>Permintaan Khusus</label><br>
        <textarea name="special_request" rows="4">{{ old('special_request') }}</textarea>
    </p>

    <button type="submit">
        Booking Sekarang
    </button>

</form>

</body>
</html>