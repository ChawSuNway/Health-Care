<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Centre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CentreController extends Controller
{
    public function index()
    {
        $centres = Centre::latest()->paginate(15);
        return view('admin.centres.index', compact('centres'));
    }

    public function create()
    {
        return view('admin.centres.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|in:diagnostic,treatment,rehabilitation,specialist,imaging,laboratory,other',
            'address'   => 'required|string|max:500',
            'city'      => 'required|string|max:100',
            'phone'     => 'required|string|max:20',
            'email'     => 'nullable|email|max:255',
            'services'  => 'nullable|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'image'     => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('centres', 'public');
        }

        Centre::create($data);

        return redirect()->route('admin.centres.index')->with('success', 'Medical centre created successfully.');
    }

    public function edit(Centre $centre)
    {
        return view('admin.centres.edit', compact('centre'));
    }

    public function update(Request $request, Centre $centre)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|in:diagnostic,treatment,rehabilitation,specialist,imaging,laboratory,other',
            'address'   => 'required|string|max:500',
            'city'      => 'required|string|max:100',
            'phone'     => 'required|string|max:20',
            'email'     => 'nullable|email|max:255',
            'services'  => 'nullable|string',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'image'     => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('centres', 'public');
        } else {
            unset($data['image']);
        }

        $centre->update($data);

        return redirect()->route('admin.centres.index')->with('success', 'Medical centre updated successfully.');
    }

    public function destroy(Centre $centre)
    {
        $centre->delete();
        return redirect()->route('admin.centres.index')->with('success', 'Medical centre deleted successfully.');
    }
}
