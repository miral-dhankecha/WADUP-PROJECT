<?php
namespace App\Http\Requests;
use Illuminate\Validation\Rule;
class MenuItemRequest extends \Illuminate\Foundation\Http\FormRequest{
 public function authorize():bool{return session('role')==='admin';}
 public function rules():array{return ['name'=>['required','max:100',Rule::unique('menu_items','name')->ignore($this->route('menu'))],'category'=>'required|exists:categories,name','description'=>'required','price'=>'required|numeric|min:1|max:10000','emoji'=>'nullable|max:4','image'=>'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'];}
 public function messages():array{return ['name.unique'=>'This name already exists (check Deleted Items too).'];}}
