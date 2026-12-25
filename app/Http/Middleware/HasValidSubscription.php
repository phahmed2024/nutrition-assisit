<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Subscription;

class HasValidSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login')->with('error', 'You must be logged in.');
        }

        // Find the user's active subscription
        $subscription = Subscription::where('user_id', $user->id)
            ->where('active', true)
            ->first();

        // Check if subscription exists, has an end date, and is not expired
        if (!$subscription || !$subscription->end || $subscription->end < now()) {
            return redirect()->route('subscriptions.show', $user->id)
                ->with('error', 'Your subscription is not valid or has expired.');
        }

        return $next($request);
    }
}
