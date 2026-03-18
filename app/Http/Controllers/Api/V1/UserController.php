<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Resources\ApiResponse;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Middleware\PermissionMiddleware;

class UserController extends Controller
{
    public static function middleware(): array
    {
        return [
            PermissionMiddleware::using('users.list')->only('index'),
            PermissionMiddleware::using('users.show')->only('show'),
            PermissionMiddleware::using('users.create')->only('store'),
            PermissionMiddleware::using('users.update')->only('update'),
            PermissionMiddleware::using('users.delete')->only('destroy'),
        ];
    }

    public function index(): JsonResponse
    {
        $users = User::with('roles')->paginate(20);

        return ApiResponse::paginated($users, UserResource::class);
    }

    public function show(User $user): JsonResponse
    {
        return ApiResponse::success(new UserResource($user->load('roles')));
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        if ($request->has('role')) {
            $user->assignRole($request->validated('role'));
        }

        return ApiResponse::success(new UserResource($user->load('roles')), 'User created', 201);
    }

    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $validated = $request->validated();

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $user->update($validated);

        if ($request->has('role')) {
            $user->syncRoles([$request->validated('role')]);
        }

        return ApiResponse::success(new UserResource($user->load('roles')), 'User updated');
    }

    public function destroy(User $user): JsonResponse
    {
        $user->delete();

        return ApiResponse::success(message: 'User deleted');
    }
}
