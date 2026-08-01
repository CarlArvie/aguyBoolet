<?php

namespace App\Http\Requests\TimeEntry;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'work_date' => 'required|date',
            'morning_in' => 'nullable|date_format:H:i',
            'morning_out' => 'nullable|date_format:H:i',
            'afternoon_in' => 'nullable|date_format:H:i',
            'afternoon_out' => 'nullable|date_format:H:i',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $data = $this->all();

            if (!empty($data['morning_in']) && !empty($data['morning_out']) && $data['morning_out'] <= $data['morning_in']) {
                $validator->errors()->add('morning_out', 'Morning Out must be after Morning In.');
            }

            if (!empty($data['morning_out']) && !empty($data['afternoon_in']) && $data['afternoon_in'] <= $data['morning_out']) {
                $validator->errors()->add('afternoon_in', 'Afternoon In must be after Morning Out.');
            }

            if (!empty($data['afternoon_in']) && !empty($data['afternoon_out']) && $data['afternoon_out'] <= $data['afternoon_in']) {
                $validator->errors()->add('afternoon_out', 'Afternoon Out must be after Afternoon In.');
            }
        });
    }
}
