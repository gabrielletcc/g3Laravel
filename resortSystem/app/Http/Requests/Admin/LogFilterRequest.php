<?php

namespace App\Http\Requests\Admin;

// Logs page filters. Use filters() for Log::filter().
class LogFilterRequest extends AdminFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'user' => ['nullable', 'integer'],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'q' => ['nullable', 'string', 'max:100'],
        ];
    }

    protected function customMessages(): array
    {
        return [
            'to.after_or_equal' => '“To” must be on or after “From”.',
        ];
    }

    /**
     * @return array{user: ?string, from: ?string, to: ?string, q: ?string}
     */
    public function filters(): array
    {
        return [
            'user' => $this->validated('user'),
            'from' => $this->validated('from'),
            'to' => $this->validated('to'),
            'q' => $this->validated('q'),
        ];
    }
}
