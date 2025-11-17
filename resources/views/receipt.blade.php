<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt #{{ $receipt_no }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .container { padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table th, table td { border: 1px solid #ddd; padding: 8px; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Exam Portal Receipt</h2>
        <p>Receipt No: {{ $receipt_no }}</p>
        <p>Date: {{ $date }}</p>
    </div>

    <div class="details">
        <strong>Applicant:</strong> {{ $submission->user->name ?? 'Guest' }} ({{ $submission->user->email ?? '' }})<br/>
        <strong>Form:</strong> {{ $submission->form->title }}<br/>
        <strong>Amount:</strong> {{ number_format($submission->amount,2) }}
    </div>

    <div>
        <h4>Submitted Data</h4>
        <table>
            <tbody>
            @foreach($submission->data as $key => $value)
                <tr>
                    <th style="text-align:left;">{{ $key }}</th>
                    <td>{!! is_array($value) ? json_encode($value) : $value !!}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <p style="margin-top:20px;">Thank you for your payment.</p>
</div>
</body>
</html>
