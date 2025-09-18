<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ChiTietPhanQuyenCreateRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id_quyen'      => 'required|exists:phan_quyens,id',
            'id_chuc_nang'  => 'required|exists:chuc_nangs,id',
        ];
    }
    public function messages(){
        return [
            'id_quyen.required'     => 'Bạn phải chọn quyền!',
            'id_quyen.exists'       => 'Quyền không tồn tại!',

            'id_chuc_nang.required' => 'Bạn phải chọn chức năng!',
            'id_chuc_nang.exists'   => 'Chức năng không tồn tại!',
        ];
    }
}
