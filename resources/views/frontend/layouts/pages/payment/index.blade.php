@extends('frontend.home')
@section('title', 'Payment Method | ' . ($website_setting->title ?? 'Nex Gen'))

@section('content')
<!-- Start Bradcaump area -->
<div class="ht__bradcaump__area bg-5" data-black-overlay="7">
    <div class="ht__bradcaump__wrap">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bradcaump__inner text-center">
                        <h2 class="bradcaump-title">Payment Methods</h2>
                        <nav class="bradcaump-inner">
                            <a class="breadcrumb-item" href="index.html">Home</a>
                            <span class="brd-separetor"><i class="zmdi zmdi-chevron-right"></i><i class="zmdi zmdi-chevron-right"></i></span>
                            <span class="breadcrumb-item active">Payment Methods</span>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Bradcaump area -->

<div class="container py-5">

    <div class="row g-4">
        @forelse($methods as $method)
            <div class="col-6">
                <div class="card shadow-sm p-3 d-flex flex-row align-items-center">
                    
                    {{-- Logo --}}
                    <div class="me-4" style="flex: 0 0 100px;">
                        @if($method->logo)
                            <img src="{{ asset($method->logo) }}" alt="{{ $method->bank_name }}" class="img-fluid border p-1" style="max-width: 100px;">
                        @else
                            <div class="border text-center p-3" style="width:100px; height:100px; display:flex; align-items:center; justify-content:center;">
                                No Logo
                            </div>
                        @endif
                    </div>

                    {{-- Bank Info --}}
                    <div class="flex-grow-1">
                        <h5 class="mb-1">{{ $method->bank_name }}</h5>
                        <p class="mb-1"><strong>Branch:</strong> {{ $method->branch_name }}</p>
                        <p class="mb-1"><strong>Account Name:</strong> {{ $method->account_name }}</p>
                        <p class="mb-1"><strong>Account Number:</strong> {{ $method->account_number }}</p>
                        <p class="mb-1"><strong>SWIFT:</strong> {{ $method->swift }}</p>
                        <p class="mb-0"><strong>Routing Number:</strong> {{ $method->routing_number }}</p>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <p class="text-center text-muted">No payment methods available.</p>
            </div>
        @endforelse
    </div>

</div>

@endsection
