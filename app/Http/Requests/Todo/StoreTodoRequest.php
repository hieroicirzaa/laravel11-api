<?php

namespace App\Http\Requests\Todo;

use Illuminate\Foundation\Http\FormRequest;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => ['required','string','max:150'],
            'description' => ['nullable','string'],
            'status'      => ['required','in:pending,in_progress,done'],
            'priority'    => ['required','in:low,medium,high'],
            'due_date'    => ['nullable','date_format:Y-m-d'],
        ];
    }
}
