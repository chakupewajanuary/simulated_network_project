<div style="max-width:1100px;margin:40px auto;font-family:Arial,sans-serif;">

    <h2 style="text-align:center;margin-bottom:20px;color:#2c3e50;">
        📄 My Transactions
    </h2>

    <!-- 🔍 FILTER FORM -->
    <form method="GET" action="{{ url('customer/transactions') }}"
        style="background:#fff;padding:15px;border-radius:10px;
               box-shadow:0 5px 15px rgba(0,0,0,0.08);
               margin-bottom:20px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">

        <!-- DATE -->
        <input type="date" name="date" value="{{ request('date') }}"
            style="padding:8px;border:1px solid #ddd;border-radius:6px;">

        <!-- MONTH -->
        <select name="month" style="padding:8px;border:1px solid #ddd;border-radius:6px;">
            <option value="">Month</option>
            @for($i=1;$i<=12;$i++)
                <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                    {{ date('F', mktime(0,0,0,$i,1)) }}
                </option>
            @endfor
        </select>

        <!-- TYPE -->
        <select name="type" style="padding:8px;border:1px solid #ddd;border-radius:6px;">
            <option value="">Type</option>
            <option value="Deposit" {{ request('type')=='Deposit'?'selected':'' }}>Deposit</option>
            <option value="Withdrawal" {{ request('type')=='Withdrawal'?'selected':'' }}>Withdrawal</option>
            <option value="Airtime" {{ request('type')=='Airtime'?'selected':'' }}>Airtime</option>
            <option value="MB_Bundle" {{ request('type')=='MB_Bundle'?'selected':'' }}>MB Bundle</option>
        </select>

        <!-- BUTTON -->
        <button type="submit"
            style="background:#2c3e50;color:white;padding:8px 15px;border:none;border-radius:6px;cursor:pointer;">
            Filter
        </button>

        <!-- RESET -->
        <a href="{{ url('customer/transactions') }}"
            style="background:#ccc;padding:8px 15px;border-radius:6px;text-decoration:none;color:black;">
            Reset
        </a>
    </form>

    <!-- TABLE -->
    <div style="overflow-x:auto;background:#fff;border-radius:12px;
                box-shadow:0 8px 25px rgba(0,0,0,0.1);">

        <table style="width:100%;border-collapse:collapse;min-width:800px;">

            <thead style="background:#2c3e50;color:white;">
                <tr>
                    <th style="padding:12px;">Receipt</th>
                    <th style="padding:12px;">Type</th>
                    <th style="padding:12px;">Amount</th>
                    <th style="padding:12px;">Charges</th>
                    <th style="padding:12px;">Agent</th>
                    <th style="padding:12px;">Date</th>
                    <th style="padding:12px;">Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($transactions as $tx)
                    <tr style="border-bottom:1px solid #eee;text-align:center;">

                        <td style="padding:10px;">{{ $tx->receipt_no }}</td>

                        <td>
                            <span style="padding:5px 10px;border-radius:20px;color:white;
                                background:
                                    {{ $tx->tx_type == 'Deposit' ? '#28a745' : '' }}
                                    {{ $tx->tx_type == 'Withdrawal' ? '#dc3545' : '' }}
                                    {{ $tx->tx_type == 'Airtime' ? '#17a2b8' : '' }}
                                    {{ $tx->tx_type == 'MB_Bundle' ? '#ffc107' : '' }};">
                                {{ $tx->tx_type }}
                            </span>
                        </td>

                        <td style="padding:10px;font-weight:bold;">
                            {{ number_format($tx->amount) }}
                        </td>

                        <td style="padding:10px;">
                            {{ number_format($tx->charges) }}
                        </td>

                        <td style="padding:10px;">
                            {{ $tx->agent->agent_code ?? 'N/A' }}
                        </td>

                        <td style="padding:10px;">
                            {{ $tx->created_at->format('d M Y, H:i') }}
                        </td>

                        <td>
                            <span style="padding:5px 10px;border-radius:20px;color:white;
                                background: {{ $tx->status == 'completed' ? '#28a745' : '#6c757d' }};">
                                {{ ucfirst($tx->status) }}
                            </span>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding:20px;text-align:center;">
                            No transactions found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>

    </div>

</div>