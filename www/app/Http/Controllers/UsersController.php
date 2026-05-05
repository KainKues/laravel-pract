<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Users;
use App\Http\Requests\StoreUsersRequest;
use App\Http\Requests\UpdateUsersRequest;


class UsersController extends Controller
{
    public function index()
    {
        $users = Users::all();
        return response()->json($users);
    }

    public function store(StoreUsersRequest $request)
    {
        $validated = $request->validated();
        $user = Users::create($validated);
        return response()->json($user);
    }

    public function show(string $id)
    {
        $user = Users::findOrFail($id);
        return response()->json($user);
    }

    public function update(UpdateUsersRequest $request, string $id)
    {
        $validated = $request->validated();
        $user = Users::findOrFail($id);
        $user->update($validated);
        return response()->json($user);
    }

    public function destroy(string $id)
    {
        $user = Users::findOrFail($id);
        $user->delete();
        return response()->json([
            'message' => 'Пользователь успешно удален'
        ]);
    }
}
