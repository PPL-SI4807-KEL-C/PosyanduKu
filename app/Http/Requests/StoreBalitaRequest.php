<?php

namespace App\Http\Requests;

class StoreBalitaRequest extends BalitaRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->baseRules();
    }
}
