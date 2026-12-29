<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return session('role') === 'admin';
    }

    public function rules(): array
    {
        $id = $this->route('category')?->id;
        return [
            'name' => ['required', 'string', 'max:60', Rule::unique('categories', 'name')->ignore($id)],
            'station' => ['required', 'string', Rule::in(array_keys(config('celestial.stations')))],
            'emoji' => ['nullable', 'string', 'max:6'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ];
    }
}
