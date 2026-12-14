@extends('agency.master_layout')
@section('title')<title>Settlements — Merchant Dashboard</title>@endsection
@section('body-header')
    <h3 class="crancy-header__title m-0">Merchant Settlements History</h3>
    <p class="crancy-header__text">Merchant Dashboard >> Settlements</p>
@endsection
@section('body-content')
<section class="crancy-adashboard crancy-show">
    <div class="container container__bscreen">
        <div class="card border-0 shadow-sm rounded-4 p-4 mg-top-30">
            <h5 class="mb-3" style="color:#2D2677;">Olympus Pay Settlement Ledger</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Settled On</th><th>Currency</th><th>Gross</th><th>Fee</th><th>Net Settled</th></tr></thead>
                    <tbody>
                        @forelse($settlements as $s)
                            <tr>
                                <td>{{ $s->settled_on }}</td>
                                <td>{{ $s->currency }}</td>
                                <td>{{ number_format($s->amount_minor / 100, 2) }}</td>
                                <td>{{ number_format($s->fee_minor / 100, 2) }}</td>
                                <td><strong>{{ number_format($s->net_settled_minor / 100, 2) }}</strong></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No settlements synced from Olympus Pay yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
