@extends('admin.layouts.app')
@section('title', 'Edit Service')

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
                        <h4 class="text-uppercase"> Edit Service <span><a href="{{ route('service.index') }}" class="btn btn-primary right">All Service</a></span></h4>

                    </div>
                    <div class="body">
                        <form class="form-horizontal" action="{{ route('service.update', $service->id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="service"><b>Service Title</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <input type="text" name="service_title" value="{{ $service->service_title }}" class="form-control">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="icon_class"><b>Service Icon</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <input type="text" name="icon_class" value="{{ $service->icon_class }}" class="form-control">
                                    </div>
                                </div>
                            </div>

{{--                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">--}}
{{--                                <label for="counter_text"><b>Completed Project</b></label>--}}
{{--                                <div class="form-group">--}}
{{--                                    <div class="" style="border: 1px solid #ccc">--}}
{{--                                        <input type="text" name="counter_text" value="{{ $service->counter_text }}" class="form-control">--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="description"><b>Description</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <textarea name="description" id="ckeditor" class="form-control ms" cols="30" rows="5">{{ $service->description }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="customFile"><b>Image (Max size : 200kb )</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <input type="file" class="form-control @error('image')invalid @enderror" id="customFile" name="image">
                                    </div>
                                    <img src="{{ asset($service->image) }}" alt="" height="40">
                                    @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="brand_id"><b>Status</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <select name="is_active" class="form-control show-tick">
                                            <option {{ $service->is_active == 1 ? 'selected' : '' }} value="1">Active</option>
                                            <option {{ $service->is_active == 0 ? 'selected' : '' }} value="0">DeActive</option>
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

@endpush
