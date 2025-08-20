<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;


class RegisterController extends Controller
{
    public function Register(Request $request)
    {
        $request->validate([
            'signname' => 'required|alpha|max:255',
            'signpass' => 'required|min:6',
        ], [
            'signname.required' => 'Enter Name',
            'signname.alpha' => 'Name Must be Fill With Alphabet',
            'signemail.required' => 'Email Is Required',
            'signemail.unique' => 'Email Already Exist',
            'signpass.required' => 'Password is Required',
            'signpass.min' => 'Minimum 6 letter Password Required'
        ]);
        $isfirstuser = Register::count() === 0;
        $table = new Register();
        $table->User_Name = $request->signname;
        $table->User_Email = $request->signemail;
        $table->Role = $isfirstuser ? 'admin' : 'user';
        $table->User_Password = Hash::make($request->signpass);
        $table->save();
        return redirect()->back()->with('success', 'Registered Successsfully');
    }

    public function login(Request $request)
    {

        $request->validate([
            'logpass' => 'required|min:6',
        ], [
            'logemail.required' => 'Email is Required',
            'logpass.required' => 'Password is Required',
            'logpass.min' => 'Minimum 6 letter Password Required',
        ]);
        $check = Register::where('User_Email', $request->logemail)->first();

        if ($check && Hash::check($request->logpass, $check->User_Password)) {

            session([
                'user_id' => $check->User_Id,
                'user_name' => $check->User_Name,
                'user_email' => $check->User_Email,
                'user_role' => $check->Role,
                'user_joined' => $check->created_at,
            ]);

            switch ($check->Role) {

                case 'admin':
                    return redirect('/admin/Dashboard');
                case 'user':
                    return redirect('/');
                default:
                    return redirect('/Error');

            }

        } else {
            return redirect('/Error')->with('login_error', 'Invalid email or password');
        }

    }

    public function User_Shows()
    {
        $show = Register::paginate(15);
        return view('Website.Admin.Seeusers', [
            'users' => $show,
        ]);
    }

    public function Edit_user($id)
    {
        $edit = Register::find($id);
        return view('Website.Admin.Edit_User', [
            'upd' => $edit,
        ]);
    }

    public function Edit_User_Info(Request $request, $id)
    {
        $change = Register::find($id);
        $change->User_Name = $request->e_name;
        $change->Role = $request->e_role;

        if (session('user_id') == $id) {
            session([
                'user_name' => $request->e_name,
                'user_role' => $request->e_role,
            ]);
        }
        $change->save();
        return redirect('/admin/User_list')->with('Success', 'Edit Successfully');
    }

    public function Delete_user($id)
    {
        $Delete = Register::findorfail($id);
        $Delete->delete();
        return redirect()->back()->with('Successed', 'Deleted Successfully');
    }

    public function Edit_Info(Request $request, $id)
    {
        $change = Register::find($id);
        $change->User_Name = $request->e_name;
        $change->Role = $request->e_role;
        $change->save();
        return redirect('/admin/User_list')->with('Success', 'Edit Successfully');
    }


    public function delete_all_user()
    {
        Register::truncate();
        return redirect('/admin/User_list')->with('hold', 'All User Deleted Successfully');
    }

}

