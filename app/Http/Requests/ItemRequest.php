<?php

namespace App\Http\Requests;

use App\Models\Item;
use App\Support\SecurityLog;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates create + update. Authorization (ownership) is done by ItemPolicy
 * in the controller, so authorize() only needs to return true here.
 */
class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', 'max:50'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'location' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(Item::STATUSES)],
            'description' => ['nullable', 'string', 'max:1000'],
            // Whitelist by extension AND real MIME type, max 2 MB
            'attachment' => [
                'nullable', 'file',
                'mimes:jpg,jpeg,png,pdf',
                'mimetypes:image/jpeg,image/png,application/pdf',
                'max:2048',
            ],
            'remove_attachment' => ['nullable', 'boolean'],
        ];
    }

    protected function passedValidation(): void
    {
        // Still stored (and escaped on output) but we record the attempt.
        foreach (['name', 'category', 'location', 'description'] as $field) {
            $value = $this->input($field);

            if (is_string($value) && SecurityLog::looksMalicious($value)) {
                SecurityLog::warning('Suspicious input in field', ['field' => $field]);
            }
        }
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($validator->errors()->has('attachment')) {
            $file = $this->file('attachment');

            SecurityLog::warning('Rejected file upload', [
                'client_name' => $file ? substr($file->getClientOriginalName(), 0, 100) : null,
                'client_mime' => $file?->getClientMimeType(),
                'size' => $file?->getSize(),
            ]);
        }

        parent::failedValidation($validator);
    }
}
