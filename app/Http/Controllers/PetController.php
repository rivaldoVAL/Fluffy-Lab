<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Customer;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $pets = Pet::with('customer');

        if ($search) {
            $pets->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $pets = $pets->paginate(10);

        return view('pets.index', compact('pets', 'search'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('pets.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name'        => 'required|string',
            'type'        => 'required|in:Anjing,Kucing',
            'size'        => 'nullable|string',
            'breed'       => 'nullable|string',
            'notes'       => 'nullable|string',
        ]);

        // 🔥 AUTO HARGA
        $price = $validated['type'] === 'Anjing' ? 150000 : 100000;

        Pet::create([
            'customer_id' => $validated['customer_id'],
            'name'        => $validated['name'],
            'type'        => $validated['type'],
            'size'        => $validated['size'] ?? null,
            'breed'       => $validated['breed'] ?? null,
            'notes'       => $validated['notes'] ?? null,
            'price'       => $price,
        ]);

        return redirect()->route('pets.index')
            ->with('success', 'Pet berhasil ditambahkan');
    }

    public function edit(Pet $pet)
    {
        $customers = Customer::all();
        return view('pets.edit', compact('pet', 'customers'));
    }

    public function update(Request $request, Pet $pet)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'name'        => 'required|string',
            'type'        => 'required|in:Anjing,Kucing',
            'size'        => 'nullable|string',
            'breed'       => 'nullable|string',
            'notes'       => 'nullable|string',
        ]);

        $price = $validated['type'] === 'Anjing' ? 150000 : 100000;

        $pet->update([
            'customer_id' => $validated['customer_id'],
            'name'        => $validated['name'],
            'type'        => $validated['type'],
            'size'        => $validated['size'] ?? null,
            'breed'       => $validated['breed'] ?? null,
            'notes'       => $validated['notes'] ?? null,
            'price'       => $price,
        ]);

        return redirect()->route('pets.index')
            ->with('success', 'Pet berhasil diupdate');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();

        return redirect()->route('pets.index')
            ->with('success', 'Pet berhasil dihapus');
    }
}