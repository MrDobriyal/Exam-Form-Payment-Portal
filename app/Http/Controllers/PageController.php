<?php

namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Submission;
use App\Models\Payment;
use Illuminate\Http\Request;

class PageController extends Controller
{

    public function forms() {
        return view('user.forms', ['forms' => Form::all()]);
    }

    public function formDetail($id) {
        return view('user.form_detail', [
            'form' => Form::findOrFail($id)
        ]);
    }

    public function submissions() {
        return view('user.submissions', [
            'submissions' => Submission::where('user_id', auth()->id())->get()
        ]);
    }

    public function submissionDetail($id) {
        return view('user.submission_detail', [
            'submission' => Submission::with('payments')->findOrFail($id)
        ]);
    }

    // ADMIN
    public function adminForms() {
        return view('admin.forms', ['forms'=>Form::all()]);
    }

    public function createForm() {
        return view('admin.create_form');
    }

    public function adminSubmissions() {
        return view('admin.submissions', ['subs'=>Submission::with('user','form')->get()]);
    }

    public function adminPayments() {
        return view('admin.payments', ['payments'=>Payment::with('submission.user')->get()]);
    }

    public function saveCreateForm(Request $r) {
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
            'amount'=>$r->amount,
        ]);
        return redirect('/admin/forms');
    }

    public function formstore(Request $r, $formId)
    {
        $form = Form::findOrFail($formId);
        $data = $r->input('data', []);
        $amount = $form->amount;

        $submission = Submission::create([
            'form_id' => $form->id,
            'user_id' => auth('web')->id(),
            'data' => $data,
            'amount' => $amount,
            'status' =>  'pending_payment'
        ]);

        // If amount zero, optionally generate receipt immediately
        if ($amount == 0) {
            // generate PDF receipt
            $this->generateReceipt($submission);
        }

        return redirect('/submissions/' . $submission->id);
    }

     protected function generateReceipt(Submission $submission)
    {
        // Minimal: call PDF generator (see section later)
        $pdfPath = app('App\Http\Controllers\PaymentController')->generatePdfReceipt($submission);
        $submission->receipt_path = $pdfPath;
        $submission->save();
    }
}
