<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('users.update', ['user' => $user]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'mobile' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'tel' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'prof_tittle' => ['nullable', 'string', 'max:255'],
            'clinic_name' => ['nullable', 'string', 'max:255'],
            'clinic_address' => ['nullable', 'string', 'max:255'],
            'clinic_contact' => ['nullable', 'string', 'max:255'],
            'whatsapp' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'clinic_slogan' => ['nullable', 'string', 'max:255'],
            'clinic_logo_path' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
            'page_bkg_clr' => ['nullable', 'string', 'max:255'],
            'text_clr' => ['nullable', 'string', 'max:255'],
            'card_bkg_clr' => ['nullable', 'string', 'max:255'],
            'hdr_bkg_clr' => ['nullable', 'string', 'max:255'],
            'hdr_text_clr' => ['nullable', 'string', 'max:255'],
            'footer_bkg_clr' => ['nullable', 'string', 'max:255'],
            'footer_text_clr' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->email !== $user->email) {
            $rules['email'] = ['required', 'string', 'email', 'max:255', 'unique:users,email'];
        }
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        if ($request->hasFile('clinic_logo_path')) {
            $path = $request->file('clinic_logo_path')->store('logos', 'public');
            $validated['clinic_logo_path'] = $path;
        }
        // if ($request->hasFile('clinic_logo_path')) {
        //     $fileName = time() . '_' . $request->clinic_logo_path->getClientOriginalName();
        //     $request->clinic_logo_path->move(public_path('images/logos'), $fileName);
        // }


        $request->user()->fill($validated)->save();

        return view('profile.edit');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
    }
}
