<?php
// app/Http/Requests/Api/Employee/ConfirmPaymentRequest.php
namespace App\Http\Requests\Api\Employee;

use Illuminate\Foundation\Http\FormRequest;

class ConfirmPaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'notes' => 'nullable|string|max:500',
        ];
    }
}