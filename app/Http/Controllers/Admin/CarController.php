<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        // withTrashed() allows us to see deleted cars as well
        $query = Car::withTrashed()->latest();

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('brand', 'like', "%{$search}%");
        }

        $cars = $query->get();
        return view('admin.cars.index', compact('cars', 'search'));
    }

    public function create()
    {
        return view('admin.cars.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price_per_day' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
        }

        Car::create([
            'name' => $request->name,
            'brand' => $request->brand,
            'price_per_day' => $request->price_per_day,
            'image' => $imagePath,
            'status' => 'available',
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Car added successfully!');
    }

    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    public function update(Request $request, Car $car)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price_per_day' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($car->image) Storage::disk('public')->delete($car->image);
            $car->image = $request->file('image')->store('cars', 'public');
        }

        $car->update([
            'name' => $request->name,
            'brand' => $request->brand,
            'price_per_day' => $request->price_per_day,
            'image' => $car->image,
        ]);

        return redirect()->route('admin.cars.index')->with('success', 'Car updated successfully!');
    }

    public function destroy(Car $car)
    {
        // Soft delete the car (it stays in the database, but hidden)
        $car->delete();
        return redirect()->route('admin.cars.index')->with('success', 'Car moved to archive (soft deleted).');
    }

    // New function to RESTORE a deleted car
    public function restore($id)
    {
        $car = Car::withTrashed()->findOrFail($id);
        $car->restore();
        return redirect()->route('admin.cars.index')->with('success', 'Car restored successfully!');
    }

    // New function to PERMANENTLY delete a car
    public function forceDelete($id)
    {
        $car = Car::withTrashed()->findOrFail($id);
        if ($car->image) Storage::disk('public')->delete($car->image);
        $car->forceDelete();
        return redirect()->route('admin.cars.index')->with('success', 'Car permanently deleted!');
    }
}