<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreJournalEntryRequest;
use App\Models\JournalEntry;
use App\Repositories\JournalEntryRepository;
use App\Services\JournalEntryService;
use function App\Helpers\logActivity;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class JournalEntryController extends ApiController
{
    public function __construct(
        private JournalEntryService $service,
        private JournalEntryRepository $repository
    ) {
        $this->authorizeResource(JournalEntry::class, 'journal_entry');
    }

    public function index()
    {
        $this->authorize('viewAny', JournalEntry::class);

        return $this->successResponse(
            $this->repository->query()->with('items.chartOfAccount')->get()
        );
    }

    public function store(StoreJournalEntryRequest $request)
    {
        $payload = $request->validated();
        $items = $payload['items'];
        unset($payload['items']);
        $payload['user_id'] = $request->user()->id;

        try {
            $entry = $this->service->createEntry($payload, $items);
            logActivity('journal_entry.created', JournalEntry::class, $entry->id);

            return $this->createdResponse($entry);
        } catch (InvalidArgumentException $exception) {
            return $this->errorResponse($exception->getMessage(), JsonResponse::HTTP_BAD_REQUEST);
        }
    }

    public function show(JournalEntry $journal_entry)
    {
        return $this->successResponse(
            $journal_entry->load(['items.chartOfAccount'])
        );
    }
}
