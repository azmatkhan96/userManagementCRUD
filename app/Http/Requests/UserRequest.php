<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class UserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // keep your existing authorization logic if any
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        (int)$userId = $this->input('id'); // get id if sent

        return [
            'name' => 'sometimes|required|string|max:100',
            'email' => "sometimes|required|email|unique:users,email,$userId",
            'password' => $this->isMethod('post') ? 'required|min:6' : 'nullable|min:6',
        ];
    }

    /**
     * Custom messages
     */
    public function messages(): array
    {
        return [
            'name.required'     => 'Name is required',
            'name.string'       => 'Name must be a string',
            'name.max'          => 'Name cannot exceed 100 characters',
            'email.required'    => 'Email is required',
            'email.email'       => 'Email must be a valid email address',
            'email.unique'      => 'This email is already taken',
            'password.required' => 'Password is required',
            'password.min'      => 'Password must be at least 6 characters',
        ];
    }

    /**
     * Return JSON on validation failure
     */
    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);

        throw new ValidationException($validator, $response);
    }
}
