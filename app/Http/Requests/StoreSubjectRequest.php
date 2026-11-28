<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class StoreSubjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'min:2'], //trường name không được bỏ trống, ít nhất 6 ký tự
            'code' => ['required', 'unique:subjects', 'min:4'], //code không được bỏ trống, không được trùng, ít nhất 4 ký tự
            'status' => ['integer'], 
            'major_id' => ['integer'], //major_id truyền vào phải là id tồn tại trong bảng majors
        ];
    }

    //tùy chỉnh thông báo lỗi validate, 
    //nếu luật nào ko khai báo thì dùng thông báo mặc định tiếng Anh
    public function messages()
    {
        return [
            'name.required' => "Không được bỏ trống tên môn",
            'name.min' => "Tên phải ít nhất 2 ký tự",
        ];
    }
}
