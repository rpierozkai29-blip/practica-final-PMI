<?php

namespace App\Http\Requests;

use App\Models\SupportTicket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // la propiedad se verifica en el controlador con la Policy
    }

    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
            'category'    => ['required', Rule::in(array_keys(SupportTicket::CATEGORIES))],
            'priority'    => ['required', Rule::in(array_keys(SupportTicket::PRIORITIES))],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'título',
            'description' => 'descripción',
            'category' => 'categoría',
            'priority' => 'prioridad',
        ];
    }
}
