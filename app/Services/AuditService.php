<?php

namespace App\Services;

use App\Repositories\AuditLogRepository;
use App\Repositories\DataChangeLogRepository;
use App\Repositories\LoginHistoryRepository;

class AuditService
{
    public function __construct(
        private AuditLogRepository $auditRepository,
        private LoginHistoryRepository $loginRepository,
        private DataChangeLogRepository $changeRepository
    ) {
    }

    public function logs(array $filters = [], int $perPage = 15)
    {
        $query = $this->auditRepository->query()->with('user');

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['action'])) {
            $query->where('action', 'like', '%'.$filters['action'].'%');
        }

        return $query->latest()->paginate($perPage);
    }

    public function loginHistory(array $filters = [], int $perPage = 15)
    {
        $query = $this->loginRepository->query()->with('user');

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['login_from']) && !empty($filters['login_to'])) {
            $query->whereBetween('login_at', [$filters['login_from'], $filters['login_to']]);
        }

        return $query->latest('login_at')->paginate($perPage);
    }

    public function dataChanges(array $filters = [], int $perPage = 15)
    {
        $query = $this->changeRepository->query()->with('user');

        if (!empty($filters['model_type'])) {
            $query->where('model_type', $filters['model_type']);
        }

        if (!empty($filters['field_name'])) {
            $query->where('field_name', $filters['field_name']);
        }

        return $query->latest()->paginate($perPage);
    }
}
