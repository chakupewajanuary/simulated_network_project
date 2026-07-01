<div style="max-width:650px;margin:40px auto;padding:25px;border-radius:12px;background:#ffffff;box-shadow:0 8px 25px rgba(0,0,0,0.1);font-family:Arial,sans-serif;">

    <!-- HEADER -->
    <h2 style="color:#d9534f;text-align:center;margin-bottom:10px;">
        ⚠ Confirm Transaction Cancellation
    </h2>

    <p style="text-align:center;color:#666;margin-bottom:20px;">
        You are about to reverse this transaction. This action is <b style="color:red;">permanent</b>.
    </p>

    <hr style="margin:15px 0;">

    <!-- TRANSACTION DETAILS -->
    <div style="background:#f8f9fa;padding:15px;border-radius:8px;line-height:1.8;color:#333;">
        <p><strong>Customer Phone:</strong> {{ $transaction->customer->account_phone_number }}</p>
        <p><strong>Receipt No:</strong> {{ $transaction->receipt_no }}</p>
        <p><strong>Transaction Type:</strong> {{ $transaction->tx_type }}</p>
        <p><strong>Amount:</strong> {{ number_format($transaction->amount, 2) }}</p>
        <p><strong>Commission:</strong> {{ number_format($transaction->agent_commission, 2) }}</p>
    </div>

    <!-- WARNING BOX -->
    <div style="margin-top:15px;background:#fff3cd;color:#856404;padding:12px;border-radius:8px;font-size:14px;">
        ⚠ <b>Warning:</b> This action will:
        <ul style="margin:8px 0 0 18px;">
            <li>Reduce customer balance</li>
            <li>Restore agent float balance</li>
            <li>Deduct agent commission</li>
        </ul>
    </div>

    <!-- success message -->
     @if(session('success'))
        <div style="margin-top:15px;background:#d4edda;color:#155724;padding:12px;border-radius:8px;font-size:14px;">
            {{ session('success') }}
        </div>
    @endif
    
     <!-- error message -->
     @if(session('error'))
        <div style="margin-top:15px;background:#f8d7da;color:#721c24;padding:12px;border-radius:8px;font-size:14px;">
            {{ session('error') }}
        </div>
    @endif


    <!-- FORM -->
    <form action="{{ url('agent/transaction/cancel') }}" method="POST" style="margin-top:25px;">

        @csrf

        <input type="hidden" name="transaction_id" value="{{ $transaction->id }}">

        <button type="submit"
            style="width:100%;padding:12px;background:#d9534f;color:white;border:none;border-radius:8px;font-size:16px;cursor:pointer;transition:0.3s;">
            Confirm & Cancel Transaction
        </button>

    </form>

    <!-- BACK LINK -->
    <div style="text-align:center;margin-top:15px;">
        <a href="{{ url()->previous() }}" style="color:#555;text-decoration:none;">
            ← Back
        </a>
    </div>

</div>