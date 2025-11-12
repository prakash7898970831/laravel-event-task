<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Events\UserCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // register user
    public function register(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|string|min:6|confirmed',
            'address'      => 'required|string|max:255',
            'city'         => 'required|string|max:255',
            'state'        => 'required|string|max:255',
            'country'      => 'required|string|max:255',
            'postal_code'  => 'required|max:6',
            'dob'          => 'nullable|date',
            'gender'       => 'nullable|in:male,female,other',
            'phone'        => 'nullable|string|max:15',
            'bio'          => 'nullable|string|max:500',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            // Create user
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            // Create address
            $user->addresses()->create([
                'address' => $request->address,
                'city'    => $request->city,
                'state'   => $request->state,
                'country' => $request->country,
                'postal_code' => $request->postal_code,
            ]);

            // Handle image upload
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('profile_images', 'public');
            }

            // Create profile
            $user->profile()->create([
                'dob'    => $request->dob,
                'gender' => $request->gender,
                'phone'  => $request->phone,
                'image'  => $imagePath ? 'storage/' . $imagePath : null,
                'bio'    => $request->bio,
            ]);

            // Fire event
            event(new UserCreated($user));

            // Flash success message
            return redirect('/')
                ->with('success', 'User registered successfully!');

        } catch (\Exception $e) {
            // Flash error message if something goes wrong
            return back()->withInput()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $user = User::with(['profile','addresses'])->findOrFail($id);
        return response()->json($user);
    }
}
