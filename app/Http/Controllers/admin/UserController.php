<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function  change(){

        return view('admin.user.change');
    }

    public function updatepassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        // Check current password
        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }
        // $AFGCDNO = 123; // afghanistan card no: $afg_card_num $AfgCardNum 
        // Update password
        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }

    public function Profile(){
        $user = auth()->user();

        return view('admin.user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'job_title' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'azbid' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
        ]);

        $user->update($validated);

        return redirect()->route('admin.Profile')->with('success', 'Profile updated successfully!');
    }

    public function index()
    {
        $users=User::paginate(10);
         return view('admin.user.all',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.index');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(UserRequest $request)
{
    $data = $request->validated();

    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();

        // Ensure the folder exists
        $destinationPath = public_path('storage/users');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // Move the uploaded file to public/storage/users
        $file->move($destinationPath, $filename);

        // Save the path for the database
        $data['photo'] = 'storage/users/' . $filename;
    }

    // Hash the password
    $data['password'] = Hash::make($data['password']);

    // Create the user
    User::create($data);

    return redirect()->back()->with('success', 'User Created Successfully!');
}


    /**
     * Update the specified resource in storage.
     */
    public function edit(Request $request,$id){


       $user=User::findorFail($id);
        return view('admin.user.edit',compact('user'));
    }
  
public function update(Request $request, string $id)
{
    $user = User::findOrFail($id);

    $user->first_name = $request->first_name;
    $user->last_name  = $request->last_name;
    $user->email      = $request->email;
    $user->job_title  = $request->job_title;
    $user->username   = $request->username;
    $user->phone      = $request->phone;
    $user->azbid      = $request->azbid;
    $user->role       = $request->role;
    $user->status     = $request->status;
    $user->bio        = $request->bio;

    // Update password if provided
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $filename = time() . '_' . $file->getClientOriginalName();
        $destinationPath = public_path('storage/users');

        // Ensure folder exists
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0777, true);
        }

        // Delete old photo if exists
        if ($user->photo && file_exists(public_path($user->photo))) {
            unlink(public_path($user->photo));
        }

        // Move new photo to public/storage/users
        $file->move($destinationPath, $filename);

        // Save relative path to DB
        $user->photo = 'storage/users/' . $filename;
    }

    $user->save();

    return redirect()->route('admin.allUsers')
                     ->with('success', 'User updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $user=User::findOrFail($id);

        if($user->photo){

            $imagepath=public_path(parse_url($user->photo,PHP_URL_PATH));
            if(file_exists($imagepath)){
                unlink($imagepath);
            }
        }


          $user->delete();

    return redirect()->back()->with('success','User Deleted Successfully');

    }
}
