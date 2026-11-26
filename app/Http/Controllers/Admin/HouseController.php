<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\House;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HouseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = House::withTrashed()->latest();

        if ($search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
        }

        $houses = $query->get();
        return view('admin.houses.index', compact('houses', 'search'));
    }

    public function create()
    {
        return view('admin.houses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'price_per_month' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('houses', 'public');
        }

        House::create([
            'title' => $request->title,
            'address' => $request->address,
            'price_per_month' => $request->price_per_month,
            'image' => $imagePath,
            'status' => 'available',
        ]);

        return redirect()->route('admin.houses.index')->with('success', 'House added successfully!');
    }

    public function edit(House $house)
    {
        return view('admin.houses.edit', compact('house'));
    }

    public function update(Request $request, House $house)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'price_per_month' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($house->image) Storage::disk('public')->delete($house->image);
            $house->image = $request->file('image')->store('houses', 'public');
        }

        $house->update([
            'title' => $request->title,
            'address' => $request->address,
            'price_per_month' => $request->price_per_month,
            'image' => $house->image,
        ]);

        return redirect()->route('admin.houses.index')->with('success', 'House updated successfully!');
    }

    public function destroy(House $house)
    {
        $house->delete();
        return redirect()->route('admin.houses.index')->with('success', 'House moved to archive (soft deleted).');
    }

    public function restore($id)
    {
        $house = House::withTrashed()->findOrFail($id);
        $house->restore();
        return redirect()->route('admin.houses.index')->with('success', 'House restored successfully!');
    }

    public function forceDelete($id)
    {
        $house = House::withTrashed()->findOrFail($id);
        if ($house->image) Storage::disk('public')->delete($house->image);
        $house->forceDelete();
        return redirect()->route('admin.houses.index')->with('success', 'House permanently deleted!');
    }
}