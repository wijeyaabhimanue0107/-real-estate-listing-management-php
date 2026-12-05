@extends('layouts.app')

@section('content')
    <h1>All Property Listings</h1>
    @if ($properties->isEmpty())
        <div class="card">No property listings yet.</div>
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
                    <p><strong>Published by:</strong> {{ $property->user->name }}</p>
                </article>
            @endforeach
        </div>
    @endif
@endsection
