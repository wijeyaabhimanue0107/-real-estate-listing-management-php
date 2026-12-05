@extends('layouts.app')

@section('content')
    <h1>My Listings</h1>
    @if ($properties->isEmpty())
        <div class="card">You have not published any properties.</div>
    @else
        <div class="grid">
            @foreach ($properties as $property)
                <article class="card property">
                    <img src="{{ asset('storage/'.$property->property_image) }}" alt="{{ $property->title }}">
                    <h3>{{ $property->title }}</h3>
                    <p>{{ $property->description }}</p>
                    <p><strong>Location:</strong> {{ $property->location }}</p>
                    <p><strong>Price:</strong> Rs. {{ number_format((float) $property->price, 2) }}</p>
                    <p><strong>Contact:</strong> {{ $property->contact_number }}</p>
                    <p><strong>Listed:</strong> {{ $property->listing_date->format('Y-m-d') }}</p>
                    <div class="actions">
                        <a class="button" href="{{ route('properties.edit', $property) }}">Edit</a>
                        <form method="POST" action="{{ route('properties.destroy', $property) }}" onsubmit="return confirm('Delete this property listing?');">
                            @csrf
                            @method('DELETE')
                            <button class="danger" type="submit">Delete</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
