<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0.01',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:draft,published'
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên khóa học là bắt buộc',
            'price.required' => 'Giá khóa học là bắt buộc',
            'price.min' => 'Giá khóa học phải lớn hơn 0',
            'image.image' => 'File phải là ảnh',
            'status.required' => 'Trạng thái là bắt buộc'
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'slug' => Str::slug($this->name)
        ]);
    }
}