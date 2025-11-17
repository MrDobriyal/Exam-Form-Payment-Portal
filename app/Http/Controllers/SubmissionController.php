<?php
namespace App\Http\Controllers;

use App\Models\Form;
use App\Models\Submission;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    public function store(Request $r, $formId)
    {
        $form = Form::findOrFail($formId);
        $data = $r->input('data', []);
        $amount = $r->input('amount', 0);

        $submission = Submission::create([
            'form_id' => $form->id,
            'user_id' => auth('api')->id(),
            'data' => $data,
            'amount' => $amount,
            'status' => $amount > 0 ? 'pending_payment' : 'paid'
        ]);

        // If amount zero, optionally generate receipt immediately
        if ($amount == 0) {
            // generate PDF receipt
            $this->generateReceipt($submission);
        }

        return response()->json($submission, 201);
    }

    public function show($id)
    {
        $submission = Submission::with('form','user','payments')->findOrFail($id);
        return response()->json($submission);
    }

    public function index()
    {
        // admin sees all, user sees own
        if (auth('api')->user()->role === 'admin') {
            $subs = Submission::with('form','user')->paginate(15);
        } else {
            $subs = Submission::with('form')->where('user_id', auth('api')->id())->paginate(15);
        }
        return response()->json($subs);
    }

    protected function generateReceipt(Submission $submission)
    {
        // Minimal: call PDF generator (see section later)
        $pdfPath = app('App\Http\Controllers\PaymentController')->generatePdfReceipt($submission);
        $submission->receipt_path = $pdfPath;
        $submission->save();
    }

    public function downloadSubmissionReceipt($submissionId, $paymentId)
{
    $payment = Payment::where('submission_id', $submissionId)
                ->where('id', $paymentId)
                ->whereNotNull('receipt_path')
                ->firstOrFail();

    return Storage::disk('local')->download($payment->receipt_path);
}

public function listSubmissionReceipts($submissionId)
{
    $submission = Submission::findOrFail($submissionId);

    $receipts = $submission->payments()
        ->whereNotNull('receipt_path')
        ->get(['id', 'amount', 'status', 'receipt_path', 'updated_at']);

    return response()->json([
        'submission_id' => $submissionId,
        'receipts' => $receipts
    ]);
}
}