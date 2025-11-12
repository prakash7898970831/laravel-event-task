<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Events\UserCreated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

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
     * Store a newly created resource in storage.
     */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:6|confirmed', // if using password_confirmation
            'address'  => 'required|string|max:255',
            'city'  => 'required|string|max:255',
            'state'  => 'required|string|max:255',
            'country'  => 'required|string|max:255',
            'postal_code'  => 'required|max:6',
            'dob'      => 'nullable|date',
            'gender'       => 'nullable|in:male,female,other',
            'phone'        => 'nullable|string|max:15',
            'bio'          => 'nullable|string|max:500',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Create user
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // Create address record
        $user->addresses()->create([
            'address' => $data['address'],
            'city' => $data['city'],
            'state' => $data['state'],
            'country' => $data['country'],
            'postal_code' => $data['postal_code'],
        ]);

        // Handle image upload (if provided)
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('profile_images', 'public');
        }

        // Create profile record
        $user->profile()->create([
            'dob'    => $data['dob'] ?? null,
            'gender' => $data['gender'] ?? null,
            'phone' => $data['phone'] ?? null,
            'image' => $imagePath ? 'storage/' . $imagePath : null,
            'bio' => $data['bio'] ?? null,
        ]);

        // Fire event
        event(new UserCreated($user));

        return response()->json([
            'message' => 'User registered successfully.',
            'user'    => $user->load('addresses', 'profile'),
        ], 201);
    }

    // Display the specified user data.
    public function show($id)
    {
        $user = User::with(['profile', 'addresses'])->findOrFail($id);

        return response()->json($user);
    }

    // Display the all user data.
    public function showAll()
    {
        // Fetch all users with profile and addresses
        $users = User::with(['profile', 'addresses'])->get();

        // Return as JSON response
        return response()->json([
            'status' => true,
            'message' => 'All users fetched successfully',
            'data' => $users
        ]);
    }

    // For Single API All Users and Single User
    public function getUsers($id = null)
    {
        if ($id) {
            // Fetch single user with relations
            $user = User::with(['profile', 'addresses'])->find($id);

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'message' => 'User fetched successfully',
                'data' => $user
            ]);
        }

        // Otherwise, return all users
        $users = User::with(['profile', 'addresses'])->get();

        return response()->json([
            'status' => true,
            'message' => 'All users fetched successfully',
            'data' => $users
        ]);
    }

    // Update the specified users in storage.
    public function update(Request $request, string $id)
    {
        //
    }

    // Remove the specified user from storage.
    public function destroy(string $id)
    {
        //
    }
}
