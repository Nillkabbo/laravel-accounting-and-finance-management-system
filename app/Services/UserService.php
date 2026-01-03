<?php

namespace App\Services;

use App\Models\Role;
use App\Models\User;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    public function __construct(UserRepository $repository)
    {
        parent::__construct($repository);
    }

    public function createWithRoles(array $attributes, array|string $roles = []): User
    {
        $attributes['password'] = isset($attributes['password'])
            ? Hash::make($attributes['password'])
            : Hash::make('password');

        $user = $this->repository->create($attributes);

        if ($roles) {
            $this->syncRoles($user, $roles);
        }

        return $user;
    }

    public function updateStatus(User $user, string $status): User
    {
        $user->status = $status;
        $user->save();

        return $user;
    }

    public function updateUser(User $user, array $attributes): User
    {
        if (isset($attributes['password'])) {
            $attributes['password'] = Hash::make($attributes['password']);
        }

        return $this->repository->update($user, $attributes);
    }

    public function syncRoles(User $user, array|string $roles): void
    {
        $roleSlugs = is_array($roles) ? $roles : [$roles];

        $roleIds = Role::whereIn('slug', $roleSlugs)->pluck('id')->toArray();

        if (!empty($roleIds)) {
            $user->roles()->sync($roleIds);
        }
    }
}
