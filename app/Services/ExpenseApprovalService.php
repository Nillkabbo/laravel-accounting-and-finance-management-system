<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\ExpenseApproval;
use App\Repositories\ExpenseApprovalRepository;
use Illuminate\Support\Facades\Auth;

class ExpenseApprovalService
{
    public function __construct(private ExpenseApprovalRepository $repository)
    {
    }

    public function submit(Expense $expense, string $note = null): ExpenseApproval
    {
        return $this->repository->create([
            'expense_id' => $expense->id,
            'approver_id' => Auth::id(),
            'note' => $note,
            'status' => ExpenseApproval::STATUS_PENDING,
        ]);
    }

    public function updateStatus(ExpenseApproval $approval, string $status, string $note = null): ExpenseApproval
    {
        return $this->repository->update($approval, [
            'status' => $status,
            'note' => $note ?? $approval->note,
        ]);
    }
}
