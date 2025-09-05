<?php

namespace App\Http\Requests;

use App\Models\Task;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Contracts\Validation\Validator;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|string|in:' . implode(',', Task::getValidStatuses()),
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Поле "Название" обязательно для заполнения',
            'title.string' => 'Поле "Название" должно быть строкой',
            'title.max' => 'Поле "Название" не должно превышать 255 символов',
            'description.string' => 'Поле "Описание" должно быть строкой',
            'description.max' => 'Поле "Описание" не должно превышать 1000 символов',
            'status.required' => 'Поле "Статус" обязательно для заполнения',
            'status.in' => 'Поле "Статус" должно быть одним из: В ожидании, В процессе, Выполнено'
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Ошибки валидации',
            'errors' => $validator->errors()
        ], 422));
    }
}
