<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class PilgrimRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        if (Auth::check()) {
            return true;
        }
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'id' => ['required', 'integer'],
            'action' => ['required', 'string', 'max:10'],
            'agent_id' => ['nullable', 'integer'],
            'group_id' => ['nullable', 'integer'],
            'package_id' => ['nullable', 'integer'],
            'type' => ['required', 'string', 'in:Hajj,Umrah'],
            'given_name' => ['required', 'string', 'max:80'],
            'sure_name' => ['required', 'string', 'max:80'],
            'dob' => ['required', 'date'],
            'sex' => ['required', 'string', 'in:Male,Female'],
            'place_of_birth' => ['nullable', 'string', 'max:100'],
            'passport_no' => ['required', 'string', 'max:20'],
            'p_issue_date' => ['required', 'date'],
            'p_expiry_date' => ['required', 'date'],
            'mobile' => ['required', 'string', 'max:15'],
            'email' => ['nullable', 'email', 'max:100'],
            'address' => ['nullable', 'string', 'max:300'],
            // 'files' => ['nullable'],
            'pre_registration_no' => ['nullable', 'string', 'max:50'],

            'mofa_no' => ['nullable', 'string', 'max:50'],
            'registration_status' => ['nullable', 'string', 'in:Pending,Approved,Rejected'],
            'registration_date' => ['nullable', 'date'],
            'mahrem_name' => ['nullable', 'string', 'max:80'],
            'mahrem_relation' => ['nullable', 'string', 'max:50'],
            'is_first_time' => ['nullable', 'in:true,false'],
            'medical_certificate_no' => ['nullable', 'string', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:500'],
        ];
    }
}
