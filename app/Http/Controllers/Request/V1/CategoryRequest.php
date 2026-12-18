<?php
namespace App\Http\Controllers\Request\V1;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
  public function authrorize(): bool
  {
    return true;
  }
  public function rules(): array
  {
    return [

    ];
  }
}