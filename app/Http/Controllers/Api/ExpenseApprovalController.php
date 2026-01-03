<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreExpenseRequest;
use App\Models\Expense;
use App\Models\ExpenseApproval;
use App\Services\ExpenseApprovalService;
use App\Services\ExpenseService;
use function App\Helpers\logActivity;
use Illuminate\Http\Request;

class ExpenseApprovalController extends ApiController
{
    public function __construct(
        private ExpenseApprovalService $service,
        private ExpenseService $expenseService
    ) {
    }

    public function submit(Request $request, Expense $expense)
    {
        $this->authorize('submit', ExpenseApproval::class);

        $approval = $this->service->submit($expense, $request->input('note'));
        logActivity('expense.approval.submitted', ExpenseApproval::class, $approval->id);

        return $this->createdResponse($approval);
    }

    public function approve(Request $request, ExpenseApproval $expense_approval)
    {
        $this->authorize('approve', $expense_approval);

        $updated = $this->service->updateStatus($expense_approval, ExpenseApproval::STATUS_APPROVED, $request->input('note'));
        logActivity('expense.approval.approved', ExpenseApproval::class, $updated->id);

        $expense = $expense_approval->expense;
        $this->expenseService->updateExpense($expense, ['status' => 'approved']);

        return $this->successResponse($updated);
    }

    public function reject(Request $request, ExpenseApproval $expense_approval)
    {
        $this->authorize('reject', $expense_approval);

        $updated = $this->service->updateStatus($expense_approval, ExpenseApproval::STATUS_REJECTED, $request->input('note'));
        logActivity('expense.approval.rejected', ExpenseApproval::class, $updated->id);

        $expense = $expense_approval->expense;
        $this->expenseService->updateExpense($expense, ['status' => 'rejected']);

        return $this->successResponse($updated);
    }
}
