@extends('admin.layouts.app')
@section('title', 'All Appointment')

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
                        <h4 class="text-uppercase"> Appointment Information <span><a href="{{ route('appointment.index') }}" class="btn btn-primary right">All Appointment</a></span></h4>

                    </div>
                    <div class="body">
                        <div class="col-md-8 mx-auto">
                            <table class="table table-bordered table-striped table-hover">
                                <thead>
                                    <tr>
                                        <th  style="text-align: left">Date</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->created_at }}</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left">Name</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->name }}</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left">Phone Number</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->phone }}</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left">Email</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->email }}</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left">Service Item</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->serviceItem->title }}</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left">Schedule Date</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->date }}</td>
                                    </tr>
                                    <tr>
                                        <th style="text-align: left">Description</th>
                                        <td>:</td>
                                        <td style="text-align: left">{{ $appointment->description }}</td>
                                    </tr>
                                </thead>
                            </table>
                        </div>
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
        $('.show_confirm').click(function(event){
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
