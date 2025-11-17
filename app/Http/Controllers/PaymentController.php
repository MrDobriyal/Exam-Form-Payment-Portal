<?php
namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // Initiate payment: create Payment record and return provider-specific data (order id / client secret)
    public function initiate(Request $r, $submissionId)
    {
        $submission = Submission::findOrFail($submissionId);

        if ($submission->status === 'paid') {
            return response()->json(['message'=>'Submission already paid'], 400);
        }

        $provider = $r->input('provider', 'razorpay'); // or stripe
        $amount = $submission->amount;

        // create local payment record
        $payment = Payment::create([
            'submission_id' => $submission->id,
            'provider' => $provider,
            'amount' => $amount,
            'status' => 'initiated',
            'meta' => null
        ]);

        // Depending on provider, create order on provider and return response
        if ($provider === 'razorpay') {
            // Razorpay server order creation (example)
            $apiKey = config('services.razorpay.key');
            $apiSecret = config('services.razorpay.secret');

            // calling via guzzle
            $client = new \GuzzleHttp\Client();
            $resp = $client->post('https://api.razorpay.com/v1/orders', [
                'auth' => [$apiKey, $apiSecret],
                'form_params' => [
                    'amount' => intval($amount),
                    'currency' => 'INR',
                    'receipt' => 'receipt_'.$payment->id
                ]
            ]);

            $body = json_decode($resp->getBody()->getContents(), true);

            // store provider order id
            $payment->provider_payment_id = $body['id'];
            $payment->meta = $body;
            $payment->save();

            return response()->json([
                'provider' => 'razorpay',
                'order' => $body,
                'payment_id' => $payment->id
            ]);
        } elseif ($provider === 'stripe') {
            // Stripe PaymentIntent creation (example)
            \Stripe\Stripe::setApiKey(config('services.stripe.secret'));
            $intent = \Stripe\PaymentIntent::create([
                'amount' => intval($amount),
                'currency' => 'INR',
                'metadata' => ['submission_id' => $submission->id]
            ]);
            $payment->provider_payment_id = $intent->id;
            $payment->meta = $intent->toArray();
            $payment->save();

            return response()->json([
                'provider' => 'stripe',
                'client_secret' => $intent->client_secret,
                'payment_id' => $payment->id
            ]);
        } else {
            return response()->json(['message'=>'Invalid provider'], 400);
        }
    }

    // Webhook
    public function providerCallback(Request $r, $provider)
    {
        if ($provider === 'razorpay') {
            // Razorpay webhook processing - verify signature using secret
            $payload = $r->getContent();
            $sig = $r->header('X-Razorpay-Signature');
            $secret = config('services.razorpay.webhook_secret');

            // Verify signature (omitted here); assume validated
            $event = json_decode($payload, true);

            // Example: event['payload']['payment']['entity']...
            // Find payment by provider_payment_id or receipt mapping
            $providerPaymentId = data_get($event, 'payload.payment.entity.order_id');
            $payment = Payment::where('provider_payment_id', $providerPaymentId)->first();

            if (!$payment) return response()->json(['message'=>'Payment not found'], 404);

            DB::transaction(function() use ($payment, $event) {
                $payment->status = 'success';
                $payment->meta = $event;
                $payment->save();

                $submission = $payment->submission;
                $submission->status = 'paid';
                // generate receipt
                $pdfPath = app('App\Http\Controllers\PaymentController')->generatePdfReceipt($submission);
                $submission->receipt_path = $pdfPath;
                $submission->save();
            });

            return response()->json(['ok']);
        } elseif ($provider === 'stripe') {
            // Stripe webhook handling - similar
            $payload = $r->getContent();
            $event = json_decode($payload, true);
            // find payment by provider id
            $pi = data_get($event,'data.object.id');
            $payment = Payment::where('provider_payment_id', $pi)->first();
            if (!$payment) return response()->json(['message'=>'Payment not found'], 404);

            DB::transaction(function() use ($payment, $event) {
                $payment->status = 'success';
                $payment->meta = $event;
                $payment->save();

                $submission = $payment->submission;
                $submission->status = 'paid';
                $pdfPath = app('App\Http\Controllers\PaymentController')->generatePdfReceipt($submission);
                $submission->receipt_path = $pdfPath;
                $submission->save();
            });

            return response()->json(['ok']);
        }

        return response()->json(['message'=>'Unsupported provider'], 400);
    }

    // Simple generator wrapper used above
    public function generatePdfReceipt(Submission $submission)
    {
        // create data
        $data = [
            'submission' => $submission->load('form','user'),
            'date' => now()->toDateTimeString(),
            'receipt_no' => 'R' . str_pad($submission->id, 6, '0', STR_PAD_LEFT)
        ];

        // render view to pdf (view at resources/views/receipt.blade.php)
        $pdf = \PDF::loadView('receipt', $data);

        $dir = storage_path('app/receipts');
        if (!file_exists($dir)) mkdir($dir, 0755, true);
        $path = "receipts/receipt_{$submission->id}.pdf";
        $pdf->save(storage_path('app/' . $path));

        return $path;
    }
}
