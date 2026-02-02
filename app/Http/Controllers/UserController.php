<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Storage; // ✅ THIS LINE


class UserController extends Controller
{
    public function addUser(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|min:3',
            'email' => 'required|email',
            'skills' => 'required|array|min:1',
            'skills.*' => 'string',
            'gender' => 'required',
            'city' => 'required',
            'age' => 'required|integer|min:18|max:100',
            'profile_image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
    ]);

    // Image upload
    $imageName = null;
    if ($request->hasFile('profile_image')) {
        $image = $request->file('profile_image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $image->storeAs('uploads', $imageName, 'public');
    }

    // Save to DB
    UserDetail::create([
        'username' => $validated['username'],
        'email' => $validated['email'],
        'skills' => implode(', ', $validated['skills']),
        'gender' => $validated['gender'],
        'city' => $validated['city'],
        'age' => $validated['age'],
        'profile_image' => $imageName,
    ]);

        return redirect('/user-data');
    }

    public function showUsers()
    {
        // Database se users lao
        $users = UserDetail::all();

        // View ko users ke saath bhejo
        return view('user-data', compact('users'));
    }
    
    // EDIT FORM
    public function edit($id)
    {
        $user = UserDetail::findOrFail($id);
        return view('edit-user', compact('user'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $user = UserDetail::findOrFail($id);

        $validated = $request->validate([
            'username' => 'required|min:3',
            'email' => 'required|email',
            'skills' => 'required|array|min:1',
            'skills.*' => 'string',
            'gender' => 'required',
            'city' => 'required',
            'age' => 'required|integer|min:18|max:100',
            'profile_image' => 'required|image|mimes:jpg,png,jpeg|max:2048',
    ]);


        if ($request->hasFile('profile_image')) {
            Storage::disk('public')->delete('uploads/'.$user->profile_image);

            $imageName = time().'.'.$request->profile_image->extension();
            $request->profile_image->storeAs('uploads', $imageName, 'public');
            $user->profile_image = $imageName;
        }
        
        

        $user->update([
            'username' => $request->username,
            'email' => $request->email,
            'skills' => implode(', ', $request->skills),
            'gender' => $request->gender,
            'city' => $request->city,
            'age' => $request->age,
        ]);

        return redirect('/user-data');
    }

    // DELETE
    public function destroyUser($id)
    {
        $user = UserDetail::findOrFail($id);

        // Delete image if exists
        if ($user->profile_image && Storage::disk('public')->exists('uploads/'.$user->profile_image)) {
            Storage::disk('public')->delete('uploads/'.$user->profile_image);
    }

    // Delete record
    $user->delete();

    return redirect('/user-data')->with('success', 'User deleted successfully');
}

}