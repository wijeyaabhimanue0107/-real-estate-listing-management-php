<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePropertyRequest;
use App\Http\Requests\UpdatePropertyRequest;
use App\Models\Property;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PropertyController extends Controller
{
    public function index(): View
    {
        $properties = Property::with('user')->latest()->get();

        return view('properties.index', compact('properties'));
    }

    public function mine(): View
    {
        $properties = request()->user()
            ->properties()
            ->latest()
            ->get();

        return view('properties.mine', compact('properties'));
    }

    public function create(): View
    {
        return view('properties.create');
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $validated['property_image'] = $request->file('property_image')->store('properties', 'public');

        $request->user()->properties()->create($validated);

        return redirect()->route('properties.mine')->with('success', 'Property listing created.');
    }

    public function edit(Property $property): View
    {
        Gate::authorize('update', $property);

        return view('properties.edit', compact('property'));
    }

    public function update(UpdatePropertyRequest $request, Property $property): RedirectResponse
    {
        $validated = $request->validated();

        if ($request->hasFile('property_image')) {
            Storage::disk('public')->delete($property->property_image);
            $validated['property_image'] = $request->file('property_image')->store('properties', 'public');
        } else {
            unset($validated['property_image']);
        }

        $property->update($validated);

        return redirect()->route('properties.mine')->with('success', 'Property listing updated.');
    }

    public function destroy(Property $property): RedirectResponse
    {
        Gate::authorize('delete', $property);

        Storage::disk('public')->delete($property->property_image);
        $property->delete();

        return redirect()->route('properties.mine')->with('success', 'Property listing deleted.');
    }
}
