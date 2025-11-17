<?php
namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;

class FormController extends Controller
{
    public function index()
    {
        $forms = Form::where('is_active', true)->get();
        return response()->json($forms);
    }

    public function show($id)
    {
        $form = Form::findOrFail($id);
        return response()->json($form);
    }

    // Admin only CRUD
    public function store(Request $r)
    {
        $r->validate([
            'title'=>'required|string',
            'fields'=>'required|array',
            'amount'=>'required|numeric',
        ]);
        $form = Form::create([
            'title'=>$r->title,
            'description'=>$r->description,
            'fields'=>$r->fields,
            'is_active'=>$r->is_active ?? true,
            'amount'=>$r->amount ?? 0,
        ]);
        return response()->json($form, 201);
    }

    public function update(Request $r,$id)
    {
        $form = Form::findOrFail($id);
        $form->update($r->only(['title','description','fields','is_active']));
        return response()->json($form);
    }

    public function destroy($id)
    {
        $form = Form::findOrFail($id);
        $form->delete();
        return response()->json(['message'=>'Deleted']);
    }
}