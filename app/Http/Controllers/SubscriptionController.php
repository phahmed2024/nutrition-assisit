<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscriptionRequest;
use App\Notifications\SubscriptionActivationNotification;
use App\Models\Subscription;
use App\Models\User;
use App\Models\SubscriptionType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

use function Symfony\Component\String\u;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptions = Subscription::with('subscriptionPackage')->get();

        return view('subscriptions.index', compact('subscriptions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $subscriptionTypes = SubscriptionType::all()->sortBy('id');
        return view('subscriptions.create', compact('subscriptionTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SubscriptionRequest $request)
    {

        $validator = Validator::make($request->all(), $request->rules());
        if ($validator->fails()) {

            dd([
                'errors' => $validator->errors()->toArray(),
                'input' => $request->all(),
            ]);
        }
        $subscription = Subscription::create($request->validated());

        return redirect()->route('subscriptions.show', Auth::id())
            ->with('success', 'Subscription created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($userID)
    {
        $subscriptions = Subscription::where('user_id', $userID)->with('subscriptionPackage')->get();

        return view('subscriptions.show', compact('subscriptions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function activate($subscriptionId)
    {
        $subscription = Subscription::findOrFail($subscriptionId);
       
        // Check if the user already has an active subscription
        $hasActive = Subscription::where('user_id', $subscription->user_id)
            ->where('active', true)
            ->where('id', '!=', $subscription->id)
            ->exists();

        if ($hasActive) {
            return redirect()->route('subscriptions.show', $subscription->user_id)
                ->with('error', 'You already have an active subscription.');
        }
        if ((int) $subscription->paied === 0) {

            $admins = User::where('role', 'admin')->get();

            foreach ($admins as $admin) {
                $admin->notify(
                    new SubscriptionActivationNotification($subscription)
                );
            }

            return redirect()
                ->route('subscriptions.show', $subscription->user_id)
                ->with(
                    'success',
                    'Activation request sent to the administrator.'
                );
        }
        if ($subscription->paied) { // make sure column name is correct
            $subscription->active = true;
            $subscription->start = now();
            $subscription->end = now()->addMonths($subscription->duration_months); // more accurate than *30 days
            $subscription->save();

            return redirect()->route('subscriptions.show', $subscription->user_id)
                ->with('success', 'Subscription activated successfully.');
        } else {
            return redirect()->route('subscriptions.show', $subscription->user_id)
                ->with('error', 'Subscription activation failed. Please complete payment first.');
        }
    }

    public function markPaid($id)
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->paied = true;
        $subscription->save();

        return back()->with('success', 'Subscription marked as paid.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subscription $subscription)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subscription $subscription)
    {
        //
    }
}
