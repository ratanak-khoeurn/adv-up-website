<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class userController extends Controller
{
    public function addUserForm()
    {
        return view('adduser');

    }
    public function listUser(Request $rq)
    {
        DB::table('users')->insert([
            'name' => $rq->input('name'),
            'email' => $rq->input('email'),
            'password' => Hash::make($rq->input('password')),
            'phone' => $rq->input('phone'),
        ]);

        return redirect()->back()->with('success', 'User added successfully');
    }
    public function userList() {
        // select * from users
        $user = DB::table('users')->get();
        return view('admin.users.user',['users'=>$user]);
    }
}
