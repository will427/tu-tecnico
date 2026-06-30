<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('login');
    }

    public function iniciarSesion(Request $request)
    {
        $checkEmailExistence = User::where('email', $request->email)->first();
        if(!empty($checkEmailExistence))
            {
                if($checkEmailExistence->password === $request->password)
                    {
                        return response()->json(['email'=>$checkEmailExistence->email, 'password'=>$checkEmailExistence->password, 'success'=>'user was found']);
                    }else
                    {
                        return response()->json(['error'=>'passwords dont match']);
                    }
            }else
            {
                return response()->json(['error'=>'Email invalido.']);
            }
    }
    public function register()
    {
        return view('register');
    }

    public function registrarUser(Request $request)
    {
        //first we validate all the fields
        $validarRequest = $request->validated();
        //do any other logic to the params before insenting them
        $validarRequest['password'] = bcrypt($validarRequest['password']);
        //to make an insertion into the db, throws a json with error 422 if it fails
        $insertarEnBase = User::create($validarRequest);
        //if it's validated and inserted correctly throws this success message
        return response()->json('success', 200);

        /*

            //all of this code is replaced by the one up above        
        $validacion->save([
            'name'=>$request->name,
            'password'=>$request->password,
            'email'=>$request->email,
            'role'=>$request->role

        ]);
        return response()->json(['success'=>'good']);

        $checkUserExistence = User::where('email', $request->email)->first();

        if(empty($checkUserExistence))
            {
                if($request->password === $request->password_confirmation)
                    {
                        $saveUser = new User();
                        $saveUser->role = $request->role;
                        $saveUser->name = $request->name;
                        $saveUser->email = $request->email;
                        $saveUser->password= $request->password;
                        $saveUser->save();
                    }else
                    {
                        return response()->json(['error'=>'passwords dont match']);
                    }
            }else
            {
                return response()->json(['error'=>'email is already in use', 'role'=>$request->role]);
            }
                */
    }

}
