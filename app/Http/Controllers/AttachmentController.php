<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadAttachmentRequest;
use App\Http\Resources\AttachmentResource;
use App\Models\Attachment;
use App\Models\Submission;
use App\Services\AttachmentService;
use Illuminate\Http\JsonResponse;

class AttachmentController extends Controller
{
    public function __construct(private readonly AttachmentService $service)
    {
    }

    public function store(UploadAttachmentRequest $request, Submission $submission): JsonResponse
    {
        $attachment = $this->service->upload($submission, $request->user(), $request->file('file'));

        return response()->json(AttachmentResource::make($attachment), 201);
    }

    public function destroy(Attachment $attachment): JsonResponse
    {
        $this->authorize('delete', $attachment);

        $this->service->delete($attachment);

        return response()->json(['message' => 'Файл удалён.']);
    }

    public function download(Attachment $attachment): JsonResponse
    {
        $this->authorize('download', $attachment);

        $url = $this->service->getDownloadUrl($attachment);

        return response()->json(['url' => $url, 'expires_in' => 1800]);
    }
}
