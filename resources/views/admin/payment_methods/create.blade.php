@extends('admin.layouts.app')
@section('title', 'Add Payment Method')

@section('admin_content')

<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Add New Payment Method</h5>
        </div>

        <div class="card-body">
            <form action="{{ route('payment-methods.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label>Bank Name *</label>
                        <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Branch Name *</label>
                        <input type="text" name="branch_name" class="form-control" value="{{ old('branch_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Account Name *</label>
                        <input type="text" name="account_name" class="form-control" value="{{ old('account_name') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Account Number *</label>
                        <input type="text" name="account_number" class="form-control" value="{{ old('account_number') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Swift *</label>
                        <input type="text" name="swift" class="form-control" value="{{ old('swift') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Routing Number *</label>
                        <input type="text" name="routing_number" class="form-control" value="{{ old('routing_number') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Logo</label>
                        <input type="file" name="logo" class="form-control" onchange="previewLogo(event)">
                        <img id="logoPreview" src="" width="100" class="mt-2 d-none">
                    </div>

                </div>

                <button type="submit" class="btn btn-success">
                    Save Payment Method
                </button>

                <a href="{{ route('payment-methods.index') }}" class="btn btn-secondary">
                    Back
                </a>

            </form>
        </div>
    </div>
</div>

<script>
function previewLogo(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('logoPreview');
        output.src = reader.result;
        output.classList.remove('d-none');
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection
