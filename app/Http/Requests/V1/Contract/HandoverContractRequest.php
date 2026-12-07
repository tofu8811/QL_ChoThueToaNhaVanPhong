<?php

namespace App\Http\Requests\V1\Contract;

use App\Http\Requests\V1\BaseApiRequest;

class HandoverContractRequest extends BaseApiRequest
{
    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'handover_date' => ['required', 'date'],
            'handover_condition' => ['required', 'string', 'in:RAW,BASIC,FULL'],
            'handover_notes' => ['nullable', 'string', 'max:1000'],
            'file' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:20480'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'handover_date.required' => 'Ngày bàn giao thực tế là bắt buộc.',
            'handover_condition.required' => 'Tiêu chuẩn bàn giao là bắt buộc.',
            'handover_condition.in' => 'Tiêu chuẩn bàn giao chỉ nhận RAW, BASIC hoặc FULL.',
            'file.mimes' => 'File biên bản bàn giao chỉ hỗ trợ định dạng PDF, PNG, JPG, JPEG.',
            'file.max' => 'Dung lượng file biên bản tối đa 20MB.',
        ];
    }
}
