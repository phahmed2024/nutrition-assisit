<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscriptionPackageRequest;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptionTypes = SubscriptionType::all()->sortBy('id');
        $subscriptionPackages = SubscriptionPackage::all()->sortBy('id');
        return view('subscriptionPackages.index', compact('subscriptionPackages', 'subscriptionTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subscriptionTypes = SubscriptionType::all()->sortBy('id');
        $subscriptionPackages = SubscriptionPackage::all()->sortBy('id');
        return view('subscriptionPackages.create', compact('subscriptionPackages', 'subscriptionTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubscriptionPackageRequest $request)
    {

        $subscriptionPackage = SubscriptionPackage::create($request->validated());

        return redirect()->route('subscriptionpackages.index')
            ->with('success', 'Subscription package created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($userID)
    {
        $subscriptionPackage = SubscriptionPackage::where('user_id', $userID)->first();

        return view('subscriptionPackages.show', compact('subscriptionPackage'));
    }

 
    public function update(Request $request, $id)
    {

              $subscriptionPackage = SubscriptionPackage::findOrFail($id);
        $subscriptionPackage->update($request->validate([
           'period_months' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]));

        return redirect()->route('subscriptionpackages.index')
            ->with('success', 'Subscription package updated successfully.');
    }


}
