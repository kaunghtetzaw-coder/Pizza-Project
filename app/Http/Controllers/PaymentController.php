<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function list() {
        $payments = Payment::when(request('searchKey'),function($query){
                                $query->where("account_name","like" ,"%".request("searchKey")."%");
                            })
                            ->orderBy('account_type')->get();


        return view('admin.payment.list',compact('payments'));
    }

    public function create(Request $request) {
        $this->validationCheck($request);

        $data = [
            'account_number' =>$request->accountNo,
            'account_name' =>$request->accountName,
            'account_type' =>$request->accountType
        ];


        Payment::create($data);
        return to_route('payment#list');
    }

    public function delete($id){
        Payment::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Category Deleted sucessfully',
        ]);
    }

    private function validationCheck(Request $request) {
        $rules = [
            'accountNo' => ['required','min:4','max:11'],
            'accountName' =>['required','string'],
            'accountType' => ['required','in:Kpay,CB pay,AYA pay,WAVE']
        ];

        $request->validate($rules);
    }
}
