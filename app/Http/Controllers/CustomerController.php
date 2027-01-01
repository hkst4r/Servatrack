<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;

class CustomerController extends Controller
{
    function index() {
        $customers = Customer::all();
        return view('customers.index', compact('customers'));
    }

function create() {
    $customer = new Customer();
    return view('customers.create', compact('customer'));
}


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

    function show($id) {
        $customer = Customer::findOrFail($id);//gives a 404 error if the customer is not found
        return view('customers.show', compact('customer'));
    }
     
    function edit($id) {
        $customer = Customer::findOrFail($id);
        return view('customers.edit', compact('customer'));
    }

    function update($id, Request $request) {
        $customer = Customer::findOrFail($id);

        $validated = $request->validate([
            'first_name'=>'required|string|max:255',
            'last_name'=>'required|string|max:255',
            'email'=>'required|email|max:255',
            'phone'=>'nullable|string|max:20',
            'address'=>'required|string|max:255'
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')
            ->with('message', 'Customer has been updated successfully!');
    }

    function destroy($id) {
        $customer = Customer::findOrFail($id);

        if ($customer->vehicles()->exists()) {
            return back()->with('error',
                'This customer cannot be deleted because they have registered vehicles.');
        }

        $customer->delete();

        return back()->with('message',
            'Customer has been deleted successfully!');
    }
}