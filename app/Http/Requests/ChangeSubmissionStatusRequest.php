<?php

namespace App\Http\Requests;

use App\Models\Submission;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChangeSubmissionStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('changeStatus', $this->route('submission'));
    }

    public function rules(): array
    {
        /** @var Submission $submission */
        $submission = $this->route('submission');
        $allowed    = Submission::ALLOWED_TRANSITIONS[$submission->status] ?? [];

        return [
            'status' => ['required', 'string', Rule::in($allowed)],
            'comment' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'status.in' => 'Недопустимый переход статуса для текущего состояния заявки.',
        ];
    }
}
