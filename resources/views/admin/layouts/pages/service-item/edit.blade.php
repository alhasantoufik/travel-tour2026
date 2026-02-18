@extends('admin.layouts.app')
@section('title', 'Edit Service Item')
@push('styles')
<link rel="stylesheet" href="{{ asset('backend') }}/assets/plugins/bootstrap-select/css/bootstrap-select.css" />
@endpush
@section('admin_content')
<div class="container-fluid">
    <!-- Horizontal Layout -->
    <div class="row clearfix">
        <div class="col-lg-12 col-md-12 col-sm-12 mt-3">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-uppercase"> Edit Service Item <span><a href="{{ route('service-item.index') }}" class="btn btn-primary right">All Service Item</a></span></h4>

                </div>
                <div class="body">
                    <form class="form-horizontal" action="{{ route('service-item.update', $serviceItem->id) }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input:
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="service_id"><b>Service Category </b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <select name="service_id" id="service_id" class="form-control">
                                        <option value=""> -- Select Service Category -- </option>
                                        @foreach($services as $service)
                                        <option value="{{ $service->id }}" @selected($service->id == $serviceItem->service_id)> {{ $service->service_title }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="title"><b>Service Item Title</b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <input type="text" id="title" name="title" class="form-control"
                                        value="{{ $serviceItem->title }}" placeholder="Enter service item title">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="button_name"><b>Button Name</b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <input type="text" id="button_name" name="button_name" class="form-control"
                                        value="{{ $serviceItem->button_name }}" placeholder="Enter button name">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="title"><b>Duration</b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <input type="text" id="duration" name="duration" class="form-control"
                                        value="{{ $serviceItem->duration }}" placeholder="Enter service Duration">
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12 col-md-12 col-sm-12 mb-3">
                            <div class="form-group">
                                <label for="description"><b>Service Description</b></label>

                                <textarea
                                    id="description"
                                    name="description"
                                    class="form-control"
                                    placeholder="Enter Service Description">
                                    {!! $serviceItem->description !!}
                                </textarea>

                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="title"><b>Service Amount (BDT)</b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <input type="number" id="amount" name="amount" class="form-control"
                                        value="{{ $serviceItem->amount }}" placeholder="Enter sService Amount (BDT)">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="customFile"><b>Image*</b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <input type="file" class="form-control @error('image')invalid @enderror" id="customFile" name="image">
                                </div>
                                <img src="{{ asset($serviceItem->image) }}" alt="Brand Image" width="40">
                                @error('image')
                                <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                            <label for="is_active"><b>Status</b></label>
                            <div class="form-group">
                                <div class="" style="border: 1px solid #ccc">
                                    <select name="is_active" class="form-control show-tick">
                                        <option {{ $serviceItem->is_active == 1 ? 'selected' : '' }} value="1">Active</option>
                                        <option {{ $serviceItem->is_active == 0 ? 'selected' : '' }} value="0">DeActive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7">
                            <button type="submit"
                                class="btn btn-raised btn-primary m-t-15 waves-effect">SAVE</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>


    </div>
    <!-- #END# Horizontal Layout -->
</div>
@endsection

@push('scripts')


<script>
    ClassicEditor
        .create(document.querySelector('#description'))
        .then(editor => {
            console.log('CKEditor Ready');
        })
        .catch(error => {
            console.error(error);
        });
</script>

@endpush