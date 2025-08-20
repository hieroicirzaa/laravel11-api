<?php

namespace App\Http\Requests\Todo;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTodoRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'title'       => ['sometimes','string','max:150'],
            'description' => ['nullable','string'],
            'status'      => ['sometimes','in:pending,in_progress,done'],
            'priority'    => ['sometimes','in:low,medium,high'],
            'due_date'    => ['nullable','date_format:Y-m-d'],
        ];
    }
}
