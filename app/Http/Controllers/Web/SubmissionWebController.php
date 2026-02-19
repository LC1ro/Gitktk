<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Contest;
use App\Models\Submission;
use App\Services\AttachmentService;
use App\Services\SubmissionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionWebController extends Controller
{
    public function __construct(
        private SubmissionService  $submissionService,
        private AttachmentService  $attachmentService,
    ) {}

    public function create(Contest $contest)
    {
        return view('submissions.create', compact('contest'));
    }

    public function store(Request $request, Contest $contest)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
        ]);

        $submission = $this->submissionService->create(Auth::user(), $contest, $request->only('title', 'description'));

        return redirect()->route('submissions.show', $submission)->with('success', 'Заявка создана.');
    }

    public function show(Submission $submission)
    {
        $user = Auth::user();
        if ($user->isParticipant() && $submission->user_id !== $user->id) {
            abort(403);
        }

        $submission->load(['user', 'contest', 'attachments', 'comments.user']);
        return view('submissions.show', compact('submission', 'user'));
    }

    public function update(Request $request, Submission $submission)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
        ]);

        $this->submissionService->update($submission, $request->only('title', 'description'));

        return redirect()->route('submissions.show', $submission)->with('success', 'Заявка обновлена.');
    }

    public function submit(Submission $submission)
    {
        $this->submissionService->submit($submission);
        return redirect()->route('submissions.show', $submission)->with('success', 'Заявка отправлена на рассмотрение.');
    }

    public function changeStatus(Request $request, Submission $submission)
    {
        $request->validate([
            'status'  => 'required|string',
            'comment' => 'nullable|string|max:2000',
        ]);

        $this->submissionService->changeStatus(
            $submission,
            $request->status,
            Auth::user(),
            $request->comment,
        );

        return redirect()->route('submissions.show', $submission)->with('success', 'Статус изменён.');
    }

    public function addComment(Request $request, Submission $submission)
    {
        $request->validate(['body' => 'required|string|max:2000']);
        $this->submissionService->addComment($submission, Auth::user(), $request->body);
        return redirect()->route('submissions.show', $submission)->with('success', 'Комментарий добавлен.');
    }

    public function uploadAttachment(Request $request, Submission $submission)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:pdf,zip,png,jpg,jpeg',
        ]);

        $this->attachmentService->upload($submission, Auth::user(), $request->file('file'));

        return redirect()->route('submissions.show', $submission)->with('success', 'Файл загружен и отправлен на проверку.');
    }

    public function deleteAttachment(Submission $submission, \App\Models\Attachment $attachment)
    {
        $this->attachmentService->delete($attachment);
        return redirect()->route('submissions.show', $submission)->with('success', 'Файл удалён.');
    }
}
