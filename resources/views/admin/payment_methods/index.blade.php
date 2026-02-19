@extends('admin.layouts.app')
@section('title', 'Payment Methods')

@section('admin_content')

<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center bg-dark text-white">
            <h5 class="mb-0">Payment Method List</h5>

            <a href="{{ route('payment-methods.create') }}" class="btn btn-light btn-sm">
                + Add New
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>#</th>
                            <th>Logo</th>
                            <th>Bank Name</th>
                            <th>Branch</th>
                            <th>Account Name</th>
                            <th>Account No</th>
                            <th>Swift</th>
                            <th>Routing</th>
                            <th width="150">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($paymentMethods as $key => $method)
                        <tr>
                            <td>{{ $paymentMethods->firstItem() + $key }}</td>

                            <td>
                                @if($method->logo)
                                    <img src="{{ asset($method->logo) }}" width="50">
                                @else
                                    N/A
                                @endif
                            </td>

                            <td>{{ $method->bank_name }}</td>
                            <td>{{ $method->branch_name }}</td>
                            <td>{{ $method->account_name }}</td>
                            <td>{{ $method->account_number }}</td>
                            <td>{{ $method->swift }}</td>
                            <td>{{ $method->routing_number }}</td>

                            <td>
                                <a href="{{ route('payment-methods.edit', $method->id) }}" 
                                   class="btn btn-sm btn-primary">
                                    Edit
                                </a>

                                <form action="{{ route('payment-methods.destroy', $method->id) }}" 
                                      method="POST" 
                                      style="display:inline-block"
                                      onsubmit="return confirm('Are you sure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted">
                                No Payment Methods Found
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $paymentMethods->links() }}
            </div>

        </div>
    </div>
</div>

@endsection
