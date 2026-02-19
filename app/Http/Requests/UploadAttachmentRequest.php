<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadAttachmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('upload', [
            \App\Models\Attachment::class,
            $this->route('submission'),
        ]);
    }

    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:10240',                     // 10 MB
                'mimes:pdf,zip,png,jpg,jpeg',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'file.max'   => 'Размер файла не должен превышать 10 MB.',
            'file.mimes' => 'Разрешённые форматы: PDF, ZIP, PNG, JPG.',
        ];
    }
}
