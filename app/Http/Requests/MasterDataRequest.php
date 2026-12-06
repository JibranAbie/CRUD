<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\IndonesianValidationMessages;
use App\Modules\Module;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Http\FormRequest;

class MasterDataRequest extends FormRequest
{
    use IndonesianValidationMessages;

    public function authorize(): bool
    {
        return true; // akses dibatasi middleware auth pada route
    }

    public function rules(): array
    {
        $module = $this->resolveModule();

        return $module->rules($this->resolveRecord($module));
    }

    public function attributes(): array
    {
        return collect($this->resolveModule()->fields())
            ->mapWithKeys(fn ($field) => [$field['name'] => strtolower($field['label'])])
            ->all();
    }

    private function resolveModule(): Module
    {
        return Module::fromKey($this->segment(1));
    }

    private function resolveRecord(Module $module): ?Model
    {
        $key = $this->route('record');

        return $key ? $module->newQuery()->findOrFail($key) : null;
    }
}
