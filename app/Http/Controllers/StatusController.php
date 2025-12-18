<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class StatusController extends Controller
{
	public function showForm()
	{
		return view('check-status');
	}

	public function lookup(Request $request)
	{
		$data = $request->validate([
			'service_code' => 'required|string|max:255',
		]);

		$code = $data['service_code'];

		$vehicle = Vehicle::with('category')->where('service_code', $code)->first();

		if (! $vehicle) {
			return view('check-status', ['error' => 'Data tidak ditemukan', 'vehicle' => null]);
		}

		return view('check-status', compact('vehicle'));
	}
}
