<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Exception;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function CustomerPage(){
        return view('pages.dashboard.customer-page');
    }

    public function CustomerList(Request $request){
        $user_id = $request->header('id');
        return Customer::where('user_id', $user_id)->get();
    }

    public function CustomerCreate(Request $request){
        $user_id = $request->header('id');

        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:customers',
            'mobile' => 'required|numeric',
        ]);

        return Customer::create([
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'mobile' => $request->input('mobile'),
            'user_id' => $user_id
        ]);
    }

    public function CustomerUpdate(Request $request){
        $customer_id = $request->input('id');
        $user_id = $request->header('id');

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'mobile' => 'required|numeric',
        ]);

        return Customer::where('id', $customer_id)->where('user_id', $user_id)->update([
            'name' => $request->input('name'),
            'mobile' => $request->input('mobile')
        ]);
    }

    public function CustomerDetails(Request $request){
        $customer_id = $request->input('id');
        $user_id = $request->header('id');
        return Customer::where('id', $customer_id)->where('user_id', $user_id)->first();
    }

    public function CustomerDelete(Request $request){
        $customer_id = $request->input('id');
        $user_id = $request->header('id');
        return Customer::where('id', $customer_id)->where('user_id', $user_id)->delete();
    }


}
