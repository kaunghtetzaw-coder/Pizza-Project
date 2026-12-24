<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function editadminPage()
    {
        return view('admin.profile.edit');
    }

    public function updateadmin(Request $request)
    {
        $this->profileValidation($request);
        $adminData = $this->getadminData($request);

        if ($request->hasFile('image')) {
            if (Auth::user()->profile != null) {
                if (file_exists(public_path('admin_img/' . Auth::user()->profile))) {
                    unlink(public_path('admin_img/' . Auth::user()->profile));
                }
            }

            $newProfile = uniqid() . "_" . $request->file('image')->getClientOriginalName();

            $request->image->move(public_path('admin_img/'), $newProfile);

            $adminData['profile'] = $newProfile;
        }

        User::where('id', Auth::user()->id)->update($adminData);

        return to_route('admin#dashboard');

    }

    public function passwordChangePage()
    {
        return view('admin.profile.passChange');
    }

    public function passwordChange(Request $request)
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

    private function getadminData($request)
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

