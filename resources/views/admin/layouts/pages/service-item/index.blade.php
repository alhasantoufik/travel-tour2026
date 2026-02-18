@extends('admin.layouts.app')
@section('title', 'All Services Item')

@push('styles')

<!-- JQuery DataTable Css -->
<link rel="stylesheet" href="{{ asset('backend') }}/assets/plugins/jquery-datatable/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="{{ asset('backend') }}/assets/css/sweetalert2.min.css">

@endpush


@section('admin_content')


<div class="container-fluid">
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 mt-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-uppercase"> All Services Item<span><a href="{{ route('service-item.create') }}" class="btn btn-primary text-white text-uppercase text-bold right">
                                + Add Service Item
                            </a></span></h4>
                </div>
                <div class="body">
                    <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Service Category</th>
                                <th>Item Name</th>
                                <th>Duration</th>
                                <th>Description</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            @forelse ($serviceItems as $key => $serviceItem)
                            <tr>
                                <th scope="row">{{ $key+1 }}</th>
                                <td><img src="{{ asset($serviceItem->image) }}" alt="Brand Image" width="40"></td>
                                <td>{{ $serviceItem->service->service_title }}</td>
                                <td>{{ $serviceItem->title }}</td>
                                <td>{{ $serviceItem->duration }}</td>
                                <td>
                                    {!! \Illuminate\Support\Str::limit(strip_tags($serviceItem->description), 50, '...') !!}
                                </td>

                                <td>{{ $serviceItem->amount }}</td>
                                <td>
                                    @if($serviceItem->is_active == 1)
                                    <a href="" class="btn btn-success">Active</a>
                                    @else
                                    <a href="" class="btn btn-danger">DeActive</a>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('service-item.edit', $serviceItem->id) }}" class="btn btn-warning"> <i class="material-icons text-white">edit</i></a>
                                    <form class="d-inline-block" action="{{ route('service-item.destroy', $serviceItem->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-raised bg-pink waves-effect show_confirm"> <i class="material-icons">delete</i> </button>
                                    </form>
                                </td>

                            </tr>
                            @empty
                            <tr>
                                Service Item Not Found! :) Please Add Item. Thank you
                            </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

@push('scripts')

<!-- Jquery DataTable Plugin Js -->
<script src="{{ asset('backend') }}/assets/bundles/datatablescripts.bundle.js"></script>
<script src="{{ asset('backend') }}/assets/plugins/jquery-datatable/buttons/dataTables.buttons.min.js"></script>
<script src="{{ asset('backend') }}/assets/plugins/jquery-datatable/buttons/buttons.bootstrap4.min.js"></script>
<script src="{{ asset('backend') }}/assets/plugins/jquery-datatable/buttons/buttons.colVis.min.js"></script>
<script src="{{ asset('backend') }}/assets/plugins/jquery-datatable/buttons/buttons.flash.min.js"></script>
<script src="{{ asset('backend') }}/assets/plugins/jquery-datatable/buttons/buttons.html5.min.js"></script>
<script src="{{ asset('backend') }}/assets/plugins/jquery-datatable/buttons/buttons.print.min.js"></script>


<!-- Custom Js -->
<script src="{{ asset('backend') }}/assets/js/pages/tables/jquery-datatable.js"></script>
<script src="{{ asset('backend') }}/assets/js/sweetalert2.all.min.js"></script>



<script>
    $('.show_confirm').click(function(event) {
        let form = $(this).closest('form');
        event.preventDefault();

        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
                Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success"
                });
            }
        });

    });
</script>

@endpush