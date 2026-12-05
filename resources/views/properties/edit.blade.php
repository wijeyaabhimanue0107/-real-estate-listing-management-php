@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Edit Property Listing</h1>
        <form method="POST" action="{{ route('properties.update', $property) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <label for="title">Property Title</label>
            <input id="title" name="title" value="{{ old('title', $property->title) }}" required>

            <label for="property_image">Property Image (leave empty to keep the current image)</label>
            <input id="property_image" type="file" name="property_image" accept="image/jpeg,image/png,image/webp">

            <label for="description">Description</label>
            <textarea id="description" name="description" required>{{ old('description', $property->description) }}</textarea>

            <label for="location">Location / Address</label>
            <input id="location" name="location" value="{{ old('location', $property->location) }}" required>

            <label for="price">Price</label>
            <input id="price" type="number" name="price" min="0" step="0.01" value="{{ old('price', $property->price) }}" required>

            <label for="contact_number">Contact Number</label>
            <input id="contact_number" name="contact_number" value="{{ old('contact_number', $property->contact_number) }}" required>

            <label for="listing_date">Listing Date</label>
            <input id="listing_date" type="date" name="listing_date" value="{{ old('listing_date', $property->listing_date->format('Y-m-d')) }}" required>

            <div style="margin-top:16px;">
                <button type="submit">Save Changes</button>
            </div>
        </form>
    </div>
@endsection
