<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\UserRequest;



class UserController extends Controller
{
    protected $service;

    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    public function store(UserRequest $request)
    {
        $user = $this->service->createUser($request->validated());
        return response()->json(['success' => true, 'data' => $user], 201);
    }

    public function update(UserRequest $request): JsonResponse
    {
        (int)$id = $request->input('id');
        $user = $this->service->updateUser($id, $request->validated());
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $user]);
    }

    public function show(Request $request)
    {
        (int)$id = $request->input('id');
        $user = $this->service->getUserById($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $user]);
    }

    public function index(): JsonResponse
    {
        $users = $this->service->getAllUsers();
        return response()->json(['success' => true, 'data' => $users]);
    }

    public function destroy(Request $request)
    {
        (int)$id = $request->input('id');
        $deleted = $this->service->deleteUser($id);
        if (!$deleted) {
            return response()->json(['success' => false, 'message' => 'User not found'], 404);
        }
        return response()->json(['success' => true, 'message' => 'User deleted successfully'], 200);
    }
}
