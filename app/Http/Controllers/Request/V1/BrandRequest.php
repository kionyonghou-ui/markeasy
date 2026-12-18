<?php
namespace App\Http\Controllers\Request\V1;

use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
{
  public function authorize(): bool
  {
    // Return true if any authenticated/guest user can make this request,
    // or add custom permission checks here.
    return true;
  }
  public function rules(): array
  {
    return [
      'name' => ['required', 'string'],
      'sub' => ['required' , 'string', 'unique:brand,sub,'],
      'description' => ['string'],
      'website' => ['string' , 'nullable'],
      'status' => ['string']
    ];
  }
}