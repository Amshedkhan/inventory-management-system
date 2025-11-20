<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DataTables;
use DB;

class UserManagmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.user.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $rules = [
                'name'        => ['required', 'string', 'max:255'],
                'email'       => ['required', 'email', 'unique:users,email'],
                'role_id'     => ['required'],
                'department'  => ['required'],
                'password'    => ['required', 'min:6'],
            ];
            
            $messages = [
                'role_id.required'    => 'Please select a role.',
                'department.required' => 'Please select a department.',
                'email.unique'        => 'This email is already registered.',
                'password.required'   => 'Password is required.',
                'password.min'        => 'Password must be at least 6 characters.',
            ];
            
            $validator = Validator::make($request->all(), $rules, $messages);
            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()], 400);
            }
           
            
           
            
            return response()->json([
               'status' => 200,
               'message' => 'success done'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' =>  $e->getMessage(),
                'message' => 'Something went wrong'
             ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
