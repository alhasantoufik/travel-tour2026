@extends('admin.layouts.app')
@section('title', 'Currency Rates')

@section('admin_content')
<div class="container">
    <h2>Today's Currency Rates</h2>

    <a href="{{ route('admin.currency.fetch') }}" class="btn btn-primary mb-3">Fetch Latest Rates</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Currency</th>
                <th>Rate (against USD)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rates as $rate)
            <tr>
                <td>{{ $rate->currency }}</td>
                <td>{{ $rate->rate }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr>
    <h3>Convert Currency</h3>
    @if(session('converted'))
        <div class="alert alert-info">
            {{ session('converted.amount') }} {{ session('converted.from') }} = 
            {{ session('converted.result') }} {{ session('converted.to') }}
        </div>
    @endif
    <form action="{{ route('admin.currency.convert') }}" method="POST">
        @csrf
        <div class="row mb-3">
            <div class="col-md-3">
                <input type="number" name="amount" class="form-control" placeholder="Amount" required>
            </div>
            <div class="col-md-3">
                <select name="from_currency" class="form-control ms" required>
                    <option value="">From Currency</option>
                    @foreach($rates as $rate)
                        <option value="{{ $rate->currency }}">{{ $rate->currency }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="to_currency" class="form-control ms" required>
                    <option value="">To Currency</option>
                    @foreach($rates as $rate)
                        <option value="{{ $rate->currency }}">{{ $rate->currency }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-success">Convert</button>
            </div>
        </div>
    </form>
</div>
@endsection
