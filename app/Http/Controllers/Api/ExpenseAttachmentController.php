<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreExpenseAttachmentRequest;
use App\Models\Expense;
use App\Models\ExpenseAttachment;
use App\Repositories\ExpenseAttachmentRepository;
use App\Services\FileStorageService;
use Illuminate\Http\Request;
use function App\Helpers\logActivity;

class ExpenseAttachmentController extends ApiController
{
    public function __construct(
        private ExpenseAttachmentRepository $repository,
        private FileStorageService $storage
    ) {
        $this->authorizeResource(ExpenseAttachment::class, 'expense_attachment');
    }

    public function store(StoreExpenseAttachmentRequest $request, Expense $expense)
    {
        $path = $this->storage->store($request->file('file'));

        $attachment = $this->repository->create([
            'expense_id' => $expense->id,
            'file_path' => $path,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_size' => $request->file('file')->getSize(),
            'mime_type' => $request->file('file')->getMimeType(),
        ]);

        logActivity('expense_attachment.created', ExpenseAttachment::class, $attachment->id);

        return $this->createdResponse($attachment);
    }

    public function show(ExpenseAttachment $expense_attachment)
    {
        return $this->successResponse($expense_attachment);
    }
}
