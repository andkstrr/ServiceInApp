<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\VehicleCategory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index()
    {
        $vehicles = Vehicle::with('category')->latest()->get();
        return view('admin.vehicles.index', compact('vehicles'));
    }

    public function create()
    {
        $categories = VehicleCategory::all();
        return view('admin.vehicles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'owner_name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:50',
            'vehicle_category_id' => 'required|exists:vehicle_categories,id',
            'complaint' => 'required|string',
            'vehicle_photo' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('vehicle_photo')) {
            try {
                $path = $request->file('vehicle_photo')->store('vehicles', 'public');
                $data['vehicle_photo'] = $path;
            } catch (\Throwable $e) {
                $data['vehicle_photo'] = '';
            }
        } else {
            $data['vehicle_photo'] = '';
        }

        // ensure unique service_code
        do {
            $code = Str::upper(Str::random(8));
        } while (Vehicle::where('service_code', $code)->exists());

        $data['service_code'] = $code;

        $vehicle = Vehicle::create($data);

        return redirect()->route('vehicles.index')->with('success', 'Berhasil menambahkan data: ' . $vehicle->service_code);
    }

    public function edit(Vehicle $vehicle)
    {
        $categories = VehicleCategory::all();
        return view('admin.vehicles.edit', compact('vehicle', 'categories'));
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $data = $request->validate([
            'owner_name' => 'required|string|max:255',
            'plate_number' => 'required|string|max:50',
            'vehicle_category_id' => 'required|exists:vehicle_categories,id',
            'complaint' => 'required|string',
            'vehicle_photo' => 'nullable|image|max:2048',
            'service_status' => 'required|in:menunggu,diproses,menunggu_sparepart,selesai,diambil',
            'mechanic_note' => 'nullable|string',
        ]);

        if ($request->hasFile('vehicle_photo')) {
            // delete old photo from storage if exists
            if ($vehicle->vehicle_photo) {
                try {
                    Storage::disk('public')->delete($vehicle->vehicle_photo);
                } catch (\Throwable $e) {
                    report($e);
                }
            }

            try {
                $path = $request->file('vehicle_photo')->store('vehicles', 'public');
                $data['vehicle_photo'] = $path;
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $vehicle->update($data);

        return redirect()->route('vehicles.index')->with('success', 'Berhasil mengubah data: ' . $vehicle->service_code);
    }

    public function destroy(Vehicle $vehicle)
    {
        if ($vehicle->vehicle_photo) {
            try {
                Storage::disk('public')->delete($vehicle->vehicle_photo);
            } catch (\Throwable $e) {
                
            }
        }

        $vehicle->delete();

        return redirect()->route('vehicles.index')->with('success', 'Berhasil menghapus data: ' . $vehicle->service_code);
    }
}
