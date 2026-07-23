<!DOCTYPE html>
<html>
<head>
    <title>Bali Bali Go Trip</title>
</head>

<body>

<h1>Bali Bali Go Trip</h1>

<h2>Destinations</h2>

@foreach($destinations as $destination)

    <p>
        {{ $destination->name }}
    </p>

@endforeach


<h2>Tour Packages</h2>

@foreach($packages as $package)

    <p>
        {{ $package->title }}
        -
        Rp {{ number_format($package->price) }}
    </p>

@endforeach


</body>
</html>