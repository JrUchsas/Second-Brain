<?php

namespace App\Http\Requests;

use App\Models\Note;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNoteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var Note|null $note */
        $note = $this->route('note');

        return $note !== null && $this->user()?->can('update', $note) === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:3'],
            'notebook_id' => [
                'nullable',
                Rule::exists('notebooks', 'id')->where('user_id', $this->user()?->id),
            ],
            'tags' => ['nullable', 'string', 'max:500'],
            'reanalyze' => ['nullable', 'boolean'],
        ];
    }
}
