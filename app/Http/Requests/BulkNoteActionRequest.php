<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkNoteActionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'action' => ['required', 'string', Rule::in(['move_notebook', 'add_tag', 'trash', 'export_zip'])],
            'note_ids' => ['required', 'array', 'min:1', 'max:100'],
            'note_ids.*' => ['required', 'string'],
            'notebook_id' => [
                'nullable',
                Rule::exists('notebooks', 'id')->where('user_id', $this->user()?->id),
            ],
            'tag' => ['nullable', 'string', 'max:50'],
        ];
    }
}
