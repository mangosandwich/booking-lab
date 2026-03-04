<?php

namespace App\Http\Requests;

use App\Helpers\FormConfig;
use Illuminate\Foundation\Http\FormRequest;

class CreateFormItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize JSON sebelum validasi
     */
    public function validationData(): array
    {
        $data = $this->all();

        // kalau ada children, normalize pakai helper
        if (isset($data['children'])) {
            $normalized = FormConfig::normalize(['children' => $data['children']]);
            $data['children'] = $normalized['children'];
        }

        return $data;
    }

    public function rules(): array
    {
        return [
            'children' => ['required', 'array'],

            'children.*.id' => ['required', 'string', 'max:100', 'distinct'],
            'children.*.name' => ['required', 'string', 'max:100', 'distinct'],
            'children.*.label' => ['nullable', 'string', 'max:100'],
            'children.*.type'  => ['required', 'in:heading,section,group,text,textarea,radio,select,checkbox,table,richtext'],
            'children.*.description' => ['nullable', 'string'],
            'children.*.is_required' => ['boolean'],
            'children.*.placeholder' => ['nullable', 'string'],
            'children.*.validation'  => ['nullable', 'string', 'max:255'],
            'children.*.data' => ['nullable', 'array'],

            'children.*.items'               => ['nullable', 'array'],
            'children.*.items.*.id' => ['required', 'string', 'max:100', 'distinct'],
            'children.*.items.*.name' => ['required', 'string', 'max:100', 'distinct'],
            'children.*.items.*.label'       => ['nullable', 'string', 'max:100'],
            'children.*.items.*.type'        => ['required', 'in:number,text,email,textarea,radio,select,checkbox,date'],
            'children.*.items.*.is_required' => ['boolean'],
            'children.*.items.*.placeholder' => ['nullable', 'string', 'max:255'],
            'children.*.items.*.validation'  => ['nullable', 'string', 'max:255'],

            'children.*.items.*.options'           => ['nullable', 'array'],
            'children.*.items.*.options.*.value'   => ['required_with:children.*.items.*.options', 'string', 'max:100'],
            'children.*.items.*.options.*.text'    => ['required_with:children.*.items.*.options', 'string', 'max:100'],

        ];
    }

    public function messages(): array
    {
        return [
            'children.required' => 'Config harus punya children.',
            'children.*.name.required' => 'Setiap group wajib punya nama.',
            'children.*.id.distinct' => 'Terdapat ID atau Name yang duplikat pada item.',
            'children.*.name.distinct' => 'Terdapat ID atau Name yang duplikat pada item.',
            'children.*.items.*.name.required' => 'Setiap item wajib punya nama.',
            'children.*.items.*.type.in' => 'Tipe input tidak valid.',
            'children.*.items.*.options.*.value.required_with' => 'Setiap opsi wajib ada value.',
            'children.*.items.*.options.*.text.required_with' => 'Setiap opsi wajib ada text.',
            'children.*.items.*.id.distinct' => 'Terdapat ID atau Name yang duplikat pada item.',
            'children.*.items.*.name.distinct' => 'Terdapat ID atau Name yang duplikat pada item.',
        ];
    }
}
