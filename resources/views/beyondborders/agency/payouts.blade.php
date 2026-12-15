@extends('agency.master_layout')
@section('title')<title>Payouts — Merchant Dashboard</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Merchant Payouts</h3>
    <p class="crancy-header__text">Merchant Dashboard >> Payouts</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <h5 class="mb-3" style="color:#2D2677;">Merchant Payout History</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Payout ID</th><th>Status</th><th>Amount</th><th>Last Synced</th></tr></thead>
                    <tbody>
                        @forelse($payouts as $p)
                            <tr>
                                <td><code>{{ $p->source_id }}</code></td>
                                <td><span class="badge bg-info text-dark">{{ $p->status }}</span></td>
                                <td>{{ $p->currency }} {{ number_format($p->amount_minor / 100, 2) }}</td>
                                <td>{{ $p->last_synced_at }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No payouts recorded yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
