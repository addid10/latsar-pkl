<?php

namespace App\Http\Controllers;

use App\Helpers\UploadHelper;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $users = User::with('roles')->whereHas('roles', function ($query) {
            $query->whereIn('id', Role::getRoleIds(['Admin', 'Koordinator TA', 'Koordinator PKL']));
        })->get();

        return $request->ajax() ? response()->json(['data' => $users]) : view('data.users.user');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::get();
        $users = User::get();
        return view('data.users.user-create', compact('roles', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            $messages = [
                'same' => 'Kata sandi tidak cocok.',
                'unique' => 'Username telah digunakan.',
            ];

            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:users',
                'confirm_password' => 'required|same:password',
            ], $messages);

            if ($validator->fails()) {
                return redirect()->back()->with(['message' => $validator->errors()->first(), 'status' => 'failed'])->withInput();
            }

            $fileName = '';
            if ($request->hasFile('image')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('image'), $request->get('name'),
                    'img/avatars');
            }

            $user = User::create([
                'name' => $request->get('name'),
                'full_name' => $request->get('full_name'),
                'email' => $request->get('email'),
                'password' => Hash::make($request->get('password')),
                'image' => $fileName,
            ]);

            $user->roles()->attach($request->get('roles'));


            DB::commit();
            return redirect()->route('user.index')->with([
                'message' => "User berhasil ditambahkan.",
                'status' => 'success']);

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $roles = Role::get();
        $user = User::findOrFail($id);
        $selectedRoles = $user->selectedRoles();

        return view('data.users.user-edit', compact('roles', 'user', 'selectedRoles'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $messages = [
                'unique' => 'Username telah digunakan.',
            ];

            $user = User::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'name' => 'required|unique:users,name,' . $user->id,
            ], $messages);

            if ($validator->fails()) {
                return redirect()->back()->with(['message' => $validator->errors()->first(), 'status' => 'failed'])->withInput();
            }

            $fileName = $request->get('old_image');
            if ($request->hasFile('image')) {
                $uploadHelper = new UploadHelper;
                $fileName = $uploadHelper->uploadFile($request->file('image'), $request->get('name'),
                    'img/avatars');
            }

            // $password = $user->password;
            // if (!empty($request->get('password'))) $password = Hash::make($request->get('password'));

            $user->update([
                'name' => $request->get('name'),
                'full_name' => $request->get('full_name'),
                'email' => $request->get('email'),
                // 'password' => $password,
                'image' => $fileName,
            ]);

            $user->roles()->sync($request->get('roles'));


            DB::commit();
            return redirect()->route('user.index')->with([
                'message' => "User berhasil diperbaharui.",
                'status' => 'success']);

        } catch (Exception $e) {
            DB::rollBack();
            return redirect()->back()->with([
                'message' => "Terjadi kesalahan dalam sistem {$e->getMessage()}",
                'status' => 'failed']);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $isActivated = 0;
        if ($user->is_activated == 0) $isActivated = 1;

        $user->update(['is_activated' => $isActivated]);
    }
}
