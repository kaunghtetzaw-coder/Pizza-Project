<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Contact;
class ContactController extends Controller
{
    public function contactPage()
    {
        return view('user.dashboard.contact');
    }

    public function contact(Request $request){
        $request->validate([
            'email' => 'required',
            'phone' => 'required|max:11',
            'message' => 'required'
        ]);

        Contact::create([
            'user_id' => Auth::user()->id,
            'user_name' => $request->name,
            'user_email' => $request->email,
            'message' => $request->message
        ]);

        return back()->with('success','message sent');
    }
}
