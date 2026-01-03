<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class UserRepository extends BaseRepository
{
    public function __construct(User $user)
    {
        parent::__construct($user);
    }

    public function findByEmail(string $email, array $columns = ['*']): ?User
    {
        return $this->model->where('email', $email)->first($columns);
    }

    public function activeUsers(): Builder
    {
        return $this->model->newQuery()->where('status', 'active');
    }

    public function inactiveUsers(): Builder
    {
        return $this->model->newQuery()->where('status', 'inactive');
    }
}
