<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'mobile' => 'nullable|string|max:255',
            'tel' => 'nullable|string|max:255',
            'prof_tittle' => 'nullable|string|max:255',
            'clinic_name' => 'nullable|string|max:255',
            'clinic_address' => 'nullable|string|max:255',
            'clinic_contact' => 'nullable|string|max:255',
            'whatsapp' => 'nullable|string|max:255',
            'clinic_slogan' => 'nullable|string|max:255',
            'clinic_logo_path' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'page_bkg_clr' => 'nullable|string|max:255',
            'text_clr' => 'nullable|string|max:255',
            'card_bkg_clr' => 'nullable|string|max:255',
            'hdr_bkg_clr' => 'nullable|string|max:255',
            'hdr_text_clr' => 'nullable|string|max:255',
            'footer_bkg_clr' => 'nullable|string|max:255',
            'footer_text_clr' => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'mobile' => $request->mobile,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'tel' => $request->tel,
            'prof_tittle' => $request->prof_tittle,
            'clinic_name' => $request->clinic_name,
            'clinic_address' => $request->clinic_address,
            'clinic_contact' => $request->clinic_contact,
            'whatsapp' => $request->whatsapp,
            'clinic_slogan' => $request->clinic_slogan,
            'clinic_logo_path' => $request->clinic_logo_path,
            'page_bkg_clr' => $request->page_bkg_clr,
            'text_clr' => $request->text_clr,
            'card_bkg_clr' => $request->card_bkg_clr,
            'hdr_bkg_clr' => $request->hdr_bkg_clr,
            'hdr_text_clr' => $request->hdr_text_clr,
            'footer_bkg_clr' => $request->footer_bkg_clr,
            'footer_text_clr' => $request->footer_text_clr,
        ]);

        event(new Registered($user));

        Auth::login($user);
        return redirect()->route('dashboard.index');
    }
}
