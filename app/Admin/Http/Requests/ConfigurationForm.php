<?php

namespace App\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use App\Core\Rules\Decimal;
use App\Core\Rules\PhoneNumber;
use App\Core\Rules\PostCode;

class ConfigurationForm extends FormRequest
{
    /**
     * Determine if the Configuration is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return collect(request()->input('keys', []))->mapWithKeys(function ($item) {
            $data = json_decode($item, true);

            return collect($data['fields'])->mapWithKeys(function ($field) use ($data) {
                $key = "{$data['key']}.{$field['name']}";

                // Check delete key exist in the request
                if (! $this->has("{$key}.delete")) {
                    return [$key => $this->getValidationRules($field['validation'] ?? 'nullable')];
                }

                return [];
            })->toArray();
        })->toArray();
    }

    /**
     * Transform validation rules into an array and map custom validation rules
     *
     * @param  string|array  $validation
     * @return array
     */
    protected function getValidationRules($validation)
    {
        $validations = is_array($validation) ? $validation : explode('|', $validation);

        $hasNullable = collect($validations)->contains(fn ($rule) => $rule === 'nullable');

        $hasRequiredLikeRule = collect($validations)->contains(function ($rule) {
            if (! is_string($rule)) {
                return false;
            }

            return Str::startsWith($rule, ['required', 'present']);
        });

        if (! $hasNullable && ! $hasRequiredLikeRule) {
            array_unshift($validations, 'nullable');
        }

        return array_map(function ($rule) {
            return match ($rule) {
                'phone' => new PhoneNumber,
                'postcode' => new PostCode,
                'decimal' => new Decimal,
                default => $rule,
            };
        }, $validations);
    }
}
