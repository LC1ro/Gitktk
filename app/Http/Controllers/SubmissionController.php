<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangeSubmissionStatusRequest;
use App\Http\Requests\StoreSubmissionRequest;
use App\Http\Requests\UpdateSubmissionRequest;
use App\Http\Resources\SubmissionResource;
use App\Models\Contest;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SubmissionController extends Controller
{
    public function __construct(private readonly SubmissionService $service)
    {
    }

    public function index(Contest $contest): AnonymousResourceCollection
    {
        $user = auth()->user();

        $query = $contest->submissions()->with(['user', 'attachments']);

        // Участник видит только свои
        if ($user->isParticipant()) {
            $query->where('user_id', $user->id);
        }

        return SubmissionResource::collection($query->paginate(20));
    }

    public function store(StoreSubmissionRequest $request, Contest $contest): JsonResponse
    {
        $submission = $this->service->create($request->user(), $contest, $request->validated());

        return response()->json(SubmissionResource::make($submission->load(['user', 'contest', 'attachments'])), 201);
    }

    public function show(Submission $submission): SubmissionResource
    {
        $this->authorize('view', $submission);

        return SubmissionResource::make($submission->load(['user', 'contest', 'attachments', 'comments.user']));
    }

    public function update(UpdateSubmissionRequest $request, Submission $submission): SubmissionResource
    {
        $submission = $this->service->update($submission, $request->validated());

        return SubmissionResource::make($submission->load(['user', 'contest', 'attachments']));
    }

    public function submit(Submission $submission): SubmissionResource
    {
        $this->authorize('submit', $submission);

        $submission = $this->service->submit($submission);

        return SubmissionResource::make($submission->load(['user', 'contest', 'attachments']));
    }

    public function changeStatus(ChangeSubmissionStatusRequest $request, Submission $submission): SubmissionResource
    {
        $submission = $this->service->changeStatus(
            $submission,
            $request->validated('status'),
            $request->user(),
            $request->validated('comment'),
        );

        return SubmissionResource::make($submission->load(['user', 'contest', 'attachments']));
    }
}
