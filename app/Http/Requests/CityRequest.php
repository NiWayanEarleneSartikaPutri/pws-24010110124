<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class CityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $wajib = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'province_id' => [
                $wajib,
                Rule::exists('provinces', 'id')->whereNull('deleted_at')
            ],
            'code' => [
                $wajib,
                'string',
                'max:10',
                Rule::unique('cities')->ignore($this->route('city'))
            ],
            'name' => [
                $wajib,
                'string',
                'max:100'
            ],
        ];
    }
}