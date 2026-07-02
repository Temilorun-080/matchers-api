<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Helpers\BaseRequest;
use App\Models\Account;
use Illuminate\Validation\Rule;
use Override;

class CreateAccountRequest extends BaseRequest
{
    
    public function authorize(): bool
    {
        return true;
    }

    #[Override]
    public function prepareForValidation(): void
    {
        $this->merge([
            'gender' =>ucfirst($this->input('gender')),
            
        ]);
       
    }

    
    public function rules(): array
    {
        return [
            'firstname'     =>['required', 'string', 'max:100'],
            'lastname'      =>['required','string','max:100'],
            'email'         =>['required','email',Rule::unique(Account::class, 'email')],
            'phone_number'   =>['required','string','regex:/^[0-9]{10,15}$/',Rule::unique(Account::class,'phone_number')],
            'house_address'  =>['required','string'],
            'profession'    =>['required','string','max:100'],
            'gender'        =>['required','in:Male,Female'],
            'passport'      =>['nullable','image','mimes:jpg,jpeg,png', 'max:2048']
        ];
    }

    #[Override]
    public function messages():array
    {
        return [
            'firstname.required' => 'Firstname need to be submitted',
            'firstname.max' => 'Firstname cannot be more than 100 character'


        ];
    }
  
}
