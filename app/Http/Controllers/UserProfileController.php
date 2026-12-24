<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    public function editUserPage()
    {
        return view('user.dashboard.profileEdit');
    }

    public function updateUser(Request $request)
    {
        $this->profileValidation($request);
        $userData = $this->getUserData($request);

        if ($request->hasFile('image')) {
            if (Auth::user()->profile != null) {
                if (file_exists(public_path('user_img/' . Auth::user()->profile))) {
                    unlink(public_path('user_img/' . Auth::user()->profile));
                }
            }

            $newProfile = uniqid() . "_" . $request->file('image')->getClientOriginalName();

            $request->image->move(public_path('user_img/'), $newProfile);

            $userData['profile'] = $newProfile;
        }

        User::where('id', Auth::user()->id)->update($userData);

        return to_route('user#home');

    }

    public function passwordPage()
    {
        return view('user.dashboard.passChange');
    }

    public function passChange(Request $request)
    {
        $oldPass = Auth::user()->password;

        if (Hash::check($request->oldPassword, $oldPass)) {
            $this->passValidation($request);

            User::where('id', Auth::user()->id)
                ->update([
                    'password' => Hash::make($request->newPassword),
                ]);

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return to_route('login');

        } else {
            return back();
        }
    }

    private function profileValidation($request)
    {
        $rules = [
            'name'  => 'required',
            'email' => 'required',
            'phone' => 'required',
        ];

        $request->validate($rules);
    }

    private function getUserData($request)
    {
        return ([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,

        ]);
    }

    private function passValidation($request)
    {
        $rules = [
            'oldPassword'     => 'required',
            'newPassword'     => 'required|min:8',
            'confirmPassword' => 'required|same:newPassword',
        ];

        $request->validate($rules);
    }

}
