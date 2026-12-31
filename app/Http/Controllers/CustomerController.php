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
}