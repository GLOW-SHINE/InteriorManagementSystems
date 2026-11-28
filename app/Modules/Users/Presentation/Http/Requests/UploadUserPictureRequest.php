<?php

namespace App\Modules\Users\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UploadUserPictureRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Production-এ এখানে user permission/policy check করুন।
        return true;
    }

    public function rules(): array
    {
        return [
            'picture' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }
}