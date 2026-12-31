<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    // Return the customers index view
    function index() {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

    // Return the customers create view
function create() {
    $customer = new Customer();
    return view('customers.create', compact('customer'));
}

// Store a new customer
function store(Request $request) {
    $validated = $request->validate([
        'first_name'=>'required|string|max:255',
        'last_name'=>'required|string|max:255',
        'email'=>'required|email|max:255',
        'phone'=>'nullable|string|max:20',
        'address'=>'required|string|max:255'
    ]);

    Customer::create($validated);

    return redirect()->route('customers.index')
        ->with('message', 'Customer has been added successfully!');
}
}