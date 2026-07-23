<!DOCTYPE html>
<html>
<head>
    <title>{{ $package->title }}</title>
</head>

<body>

<h1>{{ $package->title }}</h1>

<img src="{{ asset('storage/'.$package->image) }}"
     width="300">


<h3>
Destinasi:
{{ $package->destination->name }}
</h3>


<p>
Durasi:
{{ $package->duration }}
</p>


<p>
Harga:
Rp {{ number_format($package->price) }}
</p>


<p>
Rating:
⭐ {{ $package->rating }}
({{ $package->total_reviews }} reviews)
</p>


<h3>Deskripsi</h3>

<p>
{{ $package->description }}
</p>



<h3>Gallery</h3>

@foreach($package->images as $image)

<img src="{{ asset('storage/'.$image->image) }}"
     width="150">

@endforeach



<h3>Fasilitas</h3>

<ul>

@foreach($package->facilities as $facility)

<li>
{{ $facility->facility }}
</li>

@endforeach

</ul>



<h3>Itinerary</h3>

@foreach($package->itineraries as $item)

<p>
{{ $item->time }} -
{{ $item->activity }}
</p>

@endforeach


<a href="{{ route('booking.create', $package->slug) }}">
    BOOK NOW
</a>

</body>
</html>