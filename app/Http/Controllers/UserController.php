<?php

namespace App\Http\Controllers;

use App\Http\Requests\guardarRegistroUsuarioRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\loginRequest;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('login');
    }

    public function iniciarSesion(loginRequest $request)
    {
        $data = $request->validated();
        //$searchUserInDB = DB::table('users')->where('email', $data['email'])->first();
        //this handles everything for us
        if(Auth::attempt(['email'=>$data['email'], 'password'=>$data['password']]))
        {

            return response()->json(['message'=>'Inicio de sesion exitoso']);
        }

        return response()->json(['errors'=>['message'=>'credenciales incorrectas']],422);
    }

    public function register()
    {
        return view('register');
    }

    public function registrarUser(guardarRegistroUsuarioRequest $request)
    {
        // first we validate all the fields
        $validarRequest = $request->validated();
        // to make an insertion into the db, throws a json with error 422 if it fails
        $insertarEnBase = User::create($validarRequest);

        // if it's validated and inserted correctly throws this success message
        return response()->json('success', 200);

    }
}
