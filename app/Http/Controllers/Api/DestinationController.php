<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\DestinationResource;
use App\Http\Controllers\Controller;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category');

        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('name', $request->category);
            });
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return DestinationResource::collection(
            $query->paginate(5)
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'description' => 'required',
            'location' => 'required',
            'category_id' => 'required',
            'ticket_price' => 'nullable',
            'open_time' => 'nullable',
            'image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('destinations', 'public');
            $validated['image'] = $path;
        }

        $destination = Destination::create($validated);

        return response()->json($destination);
    }


    public function show($id)
    {
        $destination = Destination::with('category')->findOrFail($id);

        return new DestinationResource($destination);

    }
}
