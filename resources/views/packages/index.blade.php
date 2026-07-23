<!DOCTYPE html>
<html>
<head>
    <title>Tour Packages</title>
</head>

<body>

<h1>Tour Packages Bali</h1>


@foreach($packages as $package)

<hr>

<h2>
    {{ $package->title }}
</h2>

<p>
    Destinasi:
    {{ $package->destination->name }}
</p>

<p>
    Harga:
    Rp {{ number_format($package->price) }}
</p>

<p>
    Rating:
    ⭐ {{ $package->rating }}
</p>


<h4>Facilities:</h4>

<ul>
@foreach($package->facilities as $facility)

<li>
    {{ $facility->facility }}
</li>

@endforeach
</ul>


@endforeach


</body>
</html>