<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Customer;

class VehicleController extends Controller
{
    //vehicles kollha, index view
    function index() {
        $vehicles = Vehicle::all();
        return view('vehicles.index', compact('vehicles'));
    }

    //create new vehcle 
    function create() {
        $vehicle = new Vehicle();
        $customers = Customer::orderBy('last_name')->get();

        return view('vehicles.create', compact('customers', 'vehicle'));
    }

    //create new vehicle
    function store(Request $request) {
        $validated = $request->validate([
            'registration_number'=>'required|string|max:255|unique:vehicles,registration_number',
            'make'=>'required|string|max:255',
            'model'=>'required|string|max:255',
            'year'=>'required|integer|min:1901|max:' . date('Y'),
            'customer_id'=>'required|integer|exists:customers,id'
        ]);

        Vehicle::create($validated);

        return redirect()->route('vehicles.index')
            ->with('message', 'Vehicle has been added successfully!');
    }

    //return indiviudal vehicle details
    function show($id) {
        $vehicle = Vehicle::findOrFail($id);

        return view('vehicles.show', compact('vehicle'));
    }

    //show vehicle edit view abd pass customers to view to be used in our dropdown
    function edit($id) {
        $vehicle = Vehicle::findOrFail($id);
        $customers = Customer::orderBy('last_name')->get();

        return view('vehicles.edit', compact('customers', 'vehicle'));
    }

    //update vehicle
    function update($id, Request $request) {
        $vehicle = Vehicle::findOrFail($id);

        $validated = $request->validate([
            'registration_number'=>'required|string|max:255|unique:vehicles,registration_number,' . $vehicle->id,
            'make'=>'required|string|max:255',
            'model'=>'required|string|max:255',
            'year'=>'required|integer|min:1901|max:' . date('Y'),
            'customer_id'=>'required|integer|exists:customers,id'
        ]);

        $vehicle->update($validated);

        return redirect()->route('vehicles.index')
            ->with('message', 'Vehicle has been updated successfully!');
    }

    // delete vehicle
    function destroy($id) {
        $vehicle = Vehicle::findOrFail($id);

        if ($vehicle->services()->exists()) {
            return back()->with('error',
                'This vehicle cannot be deleted because it has service records.');
        }

        $vehicle->delete();

        return back()->with('message',
            'Vehicle has been deleted successfully!');
    }
}