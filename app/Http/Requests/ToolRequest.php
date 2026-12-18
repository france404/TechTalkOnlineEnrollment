<?php

namespace App\Http\Requests;

use App\Models\Tool;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ToolRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $creating = ! $this->route('tool') instanceof Tool;

        return [
            'name' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => [$creating ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Please enter a tool name.',
            'price.required' => 'Please enter a price.',
            'stock.required' => 'Please enter the stock quantity.',
            'image.required' => 'Please upload a tool image.',
            'image.image' => 'The tool image must be a JPG, PNG, or WEBP image.',
            'image.mimes' => 'The tool image must be a JPG, PNG, or WEBP image.',
            'image.max' => 'The tool image must not be larger than 4 MB.',
        ];
    }

    /**
     * Tool attributes for create and update, excluding the image upload.
     *
     * @return array<string, mixed>
     */
    public function toolAttributes(): array
    {
        return [
            'name' => $this->string('name')->value(),
            'description' => $this->string('description')->value() ?: null,
            'price' => $this->float('price'),
            'stock' => $this->integer('stock'),
            'is_active' => $this->boolean('is_active', true),
        ];
    }
}
