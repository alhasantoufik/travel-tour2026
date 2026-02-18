@extends('frontend.home')
@section('title', 'Currency | ' . ($website_setting->title ?? 'Nex Gen'))

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    :root {
        --primary-color: #4e73df;
        --secondary-color: #1cc88a;
    }
    .currency-card {
        border: none;
        border-radius: 15px;
        transition: transform 0.3s ease;
        background: #ffffff;
    }
    .currency-table thead {
        background-color: #f8f9fc;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }
    .table th, .table td {
        vertical-align: middle !important;
        padding: 15px;
    }
    .badge-currency {
        background: #f1f4f9;
        color: #4e73df;
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 700;
    }
    .btn-fetch {
        border-radius: 30px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-fetch:hover {
        box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);
    }
    /* Select2 Customization */
    .select2-container--default .select2-selection--single {
        height: 45px !important;
        border: 1px solid #d1d3e2 !important;
        border-radius: 8px !important;
        padding: 8px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 43px !important;
    }
    .input-amount {
        height: 45px;
        border-radius: 8px;
        border: 1px solid #d1d3e2;
    }
    .result-box {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 25px;
    }
</style>
@endpush

@section('content')

<div class="ht__bradcaump__area bg-5" style="background-image: url('{{ asset('frontend/images/bg/5.jpg') }}'); padding: 60px 0;" data-black-overlay="7">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="bradcaump__inner text-center">
                    <h2 class="bradcaump-title text-white">Currency Converter</h2>
                    <nav class="bradcaump-inner">
                        <a class="breadcrumb-item text-white" href="/">Home</a>
                        <span class="text-white mx-2"><i class="zmdi zmdi-chevron-right"></i></span>
                        <span class="breadcrumb-item active text-primary">Exchange Rates</span>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    
    <div class="row">
        <div class="col-lg-6 mb-4">
            <div class="card currency-card shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Currency</th>
                                    <th class="text-right">Rate</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rates as $rate)
                                <tr>
                                    <td>
                                        <span class="badge-currency">{{ $rate->currency }}</span>
                                    </td>
                                    <td class="text-right font-weight-bold text-dark">
                                        {{ number_format($rate->rate, 4) }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">No data found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $rates->links('pagination::bootstrap-4') }}
            </div>
        </div>

        <div class="col-lg-6">
            <h4 class="font-weight-bold text-dark mb-4">Quick Converter</h4>
            
            <div class="card currency-card shadow-lg">
                <div class="card-body p-4">
                    
                    {{-- Conversion Result Display --}}
                    @if(session('converted'))
                    <div class="result-box text-center shadow-sm animated fadeIn">
                        <small class="text-dark d-block mb-1">Total Conversion</small>
                        <h3 class="m-0 font-weight-bold">
                            {{ number_format(session('converted.amount'), 2) }} {{ session('converted.from') }}
                        </h3>
                        <div class="my-2"><i class="zmdi zmdi-long-arrow-down"></i></div>
                        <h2 class="m-0 font-weight-bold text-warning">
                            {{ number_format(session('converted.result'), 2) }} {{ session('converted.to') }}
                        </h2>
                    </div>
                    @endif

                    <form action="{{ route('currency.convert') }}" method="POST">
                        @csrf
                        <div class="form-group mb-4">
                            <label class="small font-weight-bold text-muted">AMOUNT TO CONVERT</label>
                            <input type="number" name="amount" step="0.01" class="form-control input-amount" placeholder="e.g. 100.00" required>
                        </div>

                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group mb-4">
                                    <label class="small font-weight-bold text-muted">FROM</label>
                                    <select name="from_currency" class="form-control select2" required>
                                        <option value="">Select</option>
                                        @foreach($allCurrencies as $item)
                                            <option value="{{ $item->currency }}">{{ $item->currency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 text-center d-none d-md-flex align-items-center justify-content-center">
                                <div class="mt-2 text-primary">
                                    <i class="zmdi zmdi-swap zmdi-hc-2x"></i>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-group mb-4">
                                    <label class="small font-weight-bold text-muted">TO</label>
                                    <select name="to_currency" class="form-control select2" required>
                                        <option value="">Select</option>
                                        @foreach($allCurrencies as $item)
                                            <option value="{{ $item->currency }}">{{ $item->currency }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 font-weight-bold shadow-sm mt-3" style="border-radius: 10px; height: 55px;">
                            <i class="zmdi zmdi-money-box"></i> CONVERT NOW
                        </button>
                    </form>
                </div>
            </div>
            
            {{-- Extra Info Card --}}
            <div class="card mt-4 border-0 bg-light rounded-lg">
                <div class="card-body p-3">
                    <p class="small text-muted mb-0">
                        <i class="zmdi zmdi-info-outline mr-1"></i> 
                        Rates are updated periodically. Last update based on USD benchmarks.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            width: '100%',
            dropdownParent: $('body') // Ensures dropdown doesn't get cut off
        });
    });
</script>
@endpush