<style>
    .container {
        width: 90%;
        margin: 20px auto;
        font-family: Arial, sans-serif;
    }

    .card {
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .card-header {
        background: #2c3e50;
        color: white;
        padding: 15px;
        font-size: 18px;
        font-weight: bold;
        /* margin-left: 30%; */
        padding-left: 40%;
    }

    .card-body {
        padding: 20px;
    }

    .row {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .col {
        flex: 1;
        min-width: 200px;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 5px;
        font-size: 14px;
    }

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        outline: none;
    }

    input:focus {
        border-color: #3498db;
    }

    .btn {
        padding: 10px 15px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        background: #3498db;
        color: white;
        width: 100%;
        font-weight: bold;
    }

    .btn:hover {
        background: #2980b9;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #2c3e50;
        color: white;
        padding: 12px;
        text-align: left;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background: #f5f5f5;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 5px;
        background: #1abc9c;
        color: white;
        font-size: 12px;
    }

    .btn-danger {
        background: #e74c3c;
        padding: 6px 10px;
        border-radius: 5px;
        color: white;
        text-decoration: none;
        font-size: 12px;
    }

    .btn-danger:hover {
        background: #c0392b;
    }

    .empty {
        text-align: center;
        padding: 20px;
        color: #777;
    }
</style>

<div class="container">

    <!-- FILTER -->
    <div class="card">
        <div class="card-body">
            <div style=" margin-bottom:20px; display:flex; align-items:center;">
                <h3>Filter Transactions</h3>
                <button style="background: #3498db; color: white; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; margin-left: 80%;"><a href="{{ url()->previous() }}">Dashboard</a></button>
            </div>
            

            <form method="GET" action="/agent/transactions">
                <div class="row">

                    <div class="col">
                        <label>Date</label>
                        <input type="date" name="date">
                    </div>

                    <div class="col">
                        <label>Month</label>
                        <input type="number" name="month" min="1" max="12" placeholder="1-12">
                    </div>

                    <div class="col">
                        <label>Customer Phone</label>
                        <input type="text" name="customer_phone" placeholder="Enter phone">
                    </div>

                    <div class="col" style="align-self: flex-end;">
                        <button type="submit" class="btn">Filter</button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- TABLE -->
    <div class="card">
        <div class="card-header">
            My Transactions
        </div>

        <div class="card-body" style="padding:0;">

            <table>
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Receipt</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Commission</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactionsAgent as $tx)
                        <tr>
                            <td>{{ $tx->customer->account_phone_number ?? 'N/A' }}</td>
                            <td>{{ $tx->receipt_no }}</td>
                            <td><span class="badge">{{ $tx->tx_type }}</span></td>
                            <td>{{ number_format($tx->amount) }}</td>
                            <td>{{ number_format($tx->agent_commission) }}</td>
                            <td>{{ $tx->created_at }}</td>
                            <td>{{ $tx->status }}</td>
                            <!-- <td>
                                <a href="#" class="btn-danger">Cancel</a>
                            </td> -->
                            <td>
                                @if($tx->status != 'cancelled')
                                    <a href="{{ route('agent.transaction.cancel.form', $tx->id) }}" class="btn-danger">
                                        Cancel
                                    </a>
                                @else
                                    <span style="color:red;">Cancelled</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty">No transactions found</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

</div>