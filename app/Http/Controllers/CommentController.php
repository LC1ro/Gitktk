<?php

namespace App\Http\Controllers;

use App\Http\Requests\AddCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CommentController extends Controller
{
    public function __construct(private readonly SubmissionService $service)
    {
    }

    public function index(Submission $submission): AnonymousResourceCollection
    {
        $this->authorize('view', $submission);

        return CommentResource::collection(
            $submission->comments()->with('user')->paginate(50)
        );
    }

    public function store(AddCommentRequest $request, Submission $submission): JsonResponse
    {
        $comment = $this->service->addComment($submission, $request->user(), $request->validated('body'));

        return response()->json(CommentResource::make($comment->load('user')), 201);
    }
}
