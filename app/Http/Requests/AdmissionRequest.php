<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdmissionRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            'date_of_birth' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'phone' => 'required|digits:10|regex:/^\d{10}$/',
            'address' => 'required|string|max:500',
            'city' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'state' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'pincode' => 'required|digits:6|regex:/^\d{6}$/',
            'parent_name' => 'required|string|max:255|regex:/^[a-zA-Z\s]+$/',
            'parent_phone' => 'required|digits:10 | regex:/^\d{10}$/',
            'tenth_percentage' => 'required|numeric|between:0,100',
            'twelfth_percentage' => 'required|numeric|between:0,100',
            'course_id' => 'required|exists:courses,id',
        ];
    }
    public function messages()
    {
        return [
            'date_of_birth.required' => 'Date of birth is required.',
            'date_of_birth.date' => 'Date of birth must be a valid date.',
            'date_of_birth.before' => 'Date of birth must be before today.',

            'gender.required' => 'Gender is required.',
            'gender.in' => 'Gender must be either male, female, or other.',

            'phone.required' => 'Phone number is required.',
            'phone.digits' => 'Phone number must be 10 digits long.',
            'phone.regex' => 'Phone number must be a valid 10-digit number.',

            'address.required' => 'Address is required.',
            'address.string' => 'Address must be a string.',
            'address.max' => 'Address must not exceed 500 characters.',

            'city.required' => 'City is required.',
            'city.string' => 'City must be a string.',
            'city.max' => 'City must not exceed 255 characters.',
            'city.regex' => 'City must contain only letters and spaces.',

            'state.required' => 'State is required.',
            'state.string' => 'State must be a string.',
            'state.max' => 'State must not exceed 255 characters.',
            'state.regex' => 'State must contain only letters and spaces.',

            'pincode.required' => 'Pincode is required.',
            'pincode.digits' => 'Pincode must be 6 digits long.',
            'pincode.regex' => 'Pincode must be a valid 6-digit number.',

            'parent_name.required' => 'Parent name is required.',
            'parent_name.string' => 'Parent name must be a string.',
            'parent_name.max' => 'Parent name must not exceed 255 characters.',
            'parent_name.regex' => 'Parent name must contain only letters and spaces.',

            'parent_phone.required' => 'Parent phone number is required.',
            'parent_phone.digits' => 'Parent phone number must be 10 digits long.',
            'parent_phone.regex' => 'Parent phone number must be a valid 10-digit number.',

            'tenth_percentage.required' => '10th percentage is required.',
            'tenth_percentage.numeric' => '10th percentage must be a number.',
            'tenth_percentage.between' => '10th percentage must be between 0 and 100.',

            'twelfth_percentage.required' => '12th percentage is required.',
            'twelfth_percentage.numeric' => '12th percentage must be a number.',
            'twelfth_percentage.between' => '12th percentage must be between 0 and 100.',

            'course_id.required' => 'Course is required.',
            'course_id.exists' => 'Selected course is not valid.',
        ];
    }
}