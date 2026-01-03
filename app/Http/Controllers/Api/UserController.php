<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\UserService;
use function App\Helpers\logActivity;

class UserController extends ApiController
{
    public function __construct(private UserService $service, private UserRepository $repository)
    {
        $this->authorizeResource(User::class, 'user');
    }

    public function index()
    {
        $this->authorize('viewAny', User::class);

        $users = $this->repository->paginate();

        return $this->successResponse($users);
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $roles = $request->input('roles', []);

        unset($data['roles']);

        $user = $this->service->createWithRoles($data, $roles);

        logActivity('user.created', User::class, $user->id, ['roles' => $roles]);

        return $this->createdResponse($user);
    }

    public function show(User $user)
    {
        return $this->successResponse($user);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();
        $roles = $request->input('roles', null);

        unset($data['roles']);

        $updated = $this->service->updateUser($user, $data);

        if (is_array($roles)) {
            $this->service->syncRoles($updated, $roles);
        }

        logActivity('user.updated', User::class, $updated->id, ['roles' => $roles]);

        return $this->successResponse($updated, 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        logActivity('user.deleted', User::class, $user->id);

        $user->delete();

        return $this->successResponse([], 'User deleted.');
    }
}
