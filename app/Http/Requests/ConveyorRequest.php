<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * @method bool hasFile(string $key)
 * @method \Illuminate\Http\UploadedFile|null file(string $key)
 * @property \App\Models\Conveyor $conveyor
 * @method mixed route(string|null $key = null, mixed $default = null)
 * @method bool has(string $key)
 * @method mixed get(string $key, mixed $default = null)
 * @method $this merge(array $input)
 */

class ConveyorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Adjust based on your authorization logic
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $conveyorId = $this->route('conveyor') ? $this->route('conveyor')->id : null;

        return [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('conveyors', 'name')->ignore($conveyorId)
            ],
            'type' => [
                'required',
                'string',
                Rule::in(array_keys(\App\Models\Conveyor::getConveyorTypes()))
            ],
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'image' => [
                'nullable',
                'image',
                'mimes:jpeg,png,jpg,gif',
                'max:5120' // 5MB
            ],
        ];
    }

    /**
     * Get custom attribute names for validator errors.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama conveyor',
            'type' => 'jenis conveyor',
            'location' => 'lokasi',
            'description' => 'deskripsi',
            'image' => 'gambar',
            'status' => 'status'
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama conveyor wajib diisi.',
            'name.unique' => 'Nama conveyor sudah digunakan.',
            'name.max' => 'Nama conveyor maksimal 255 karakter.',

            'type.required' => 'Jenis conveyor wajib dipilih.',
            'type.in' => 'Jenis conveyor tidak valid.',

            'location.required' => 'Lokasi wajib diisi.',
            'location.max' => 'Lokasi maksimal 255 karakter.',

            'description.max' => 'Deskripsi maksimal 1000 karakter.',

            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar yang diizinkan: jpeg, png, jpg, gif.',
            'image.max' => 'Ukuran gambar maksimal 5MB.',

            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Convert empty strings to null for nullable fields
        $nullable_fields = ['description'];

        foreach ($nullable_fields as $field) {
            if ($this->has($field) && $this->get($field) === '') {
                $this->merge([$field => null]);
            }
        }
    }
}
