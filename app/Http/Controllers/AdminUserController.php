<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminUserController extends Controller
{
    public function store(Request $request)
    {
           $validator = Validator::make($request->all(), [
                'username'=>'unique:users',
           ]);

            if($validator->fails()){
                return redirect()->route('user')->with('error', 'Username has already been taken');
            }
            else{
                $file = $request->file('profile');
                $ext = $file->extension();
                $final_name = date("YmdHis")."newphoto".".".$ext;
                $destinationPath= public_path('Uploads/User/');
                $file->move($destinationPath, $final_name);

                $data = $request->only([
                    'fname', 'lname', 'role','username', 'password', 'profile'
                ]);

                $data['fname'] = ucfirst($request->fname);
                $data['lname'] = ucfirst($request->lname);
                $data['password'] = Hash::make($request->password);
                $data['profile'] = $final_name;

                DB::table('users')->insert($data);

                return redirect()->route('user')->with('message', 'Added Successfully.');
            }
    }

    public function delete($id){
        $user = User::find($id);
        $user->delete();

        return response()->json([
            'status'=>200,
            'message'=>"Deleted Successfully!",
        ]);
    }
}
