@extends('admin.layouts.app')
@section('title', 'Edit Pricing Plan')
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
                        <h4 class="text-uppercase"> Edit Pricing Plan <span><a href="{{ route('price-plan.index') }}" class="btn btn-primary right">All Pricing Plan</a></span></h4>
                    </div>
                    <div class="body">
                        <form class="form-horizontal" action="{{ route('price-plan.update', $pricePlan->id) }}"
                              method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="name"><b>Plan Name</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <input type="text" name="name" class="form-control"
                                               value="{{ old('name', isset($pricePlan) ? $pricePlan->name : '') }}"
                                               placeholder="Enter plan name">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="price"><b>Monthly Price (Per Worker)</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <input type="text" name="price" class="form-control"
                                               value="{{ old('price', isset($pricePlan) ? $pricePlan->price : '') }}"
                                               placeholder="Enter monthly price">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="billing_cycle"><b>Billing Cycle</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <input type="text" name="billing_cycle" class="form-control"
                                               value="{{ old('billing_cycle', isset($pricePlan) ? $pricePlan->billing_cycle : '') }}"
                                               placeholder="Enter billing cycle">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="features"><b>Features</b></label>
                                <div id="feature-group">
                                    @if(old('feature_keys'))
                                        @foreach(old('feature_keys') as $i => $key)
                                            <div class="row mb-2">
                                                <div class="col-md-5">
                                                    <input type="text" name="feature_keys[]" class="form-control" value="{{ $key }}" placeholder="Feature name">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="text" name="feature_values[]" class="form-control" value="{{ old('feature_values')[$i] }}" placeholder="Feature value">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-feature">Remove</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @elseif(isset($pricePlan) && is_array($pricePlan->features))
                                        @foreach($pricePlan->features as $key => $value)
                                            <div class="row mb-2">
                                                <div class="col-md-5">
                                                    <input type="text" name="feature_keys[]" class="form-control" value="{{ $key }}" placeholder="Feature name">
                                                </div>
                                                <div class="col-md-5">
                                                    <input type="text" name="feature_values[]" class="form-control" value="{{ $value }}" placeholder="Feature value">
                                                </div>
                                                <div class="col-md-2">
                                                    <button type="button" class="btn btn-danger remove-feature">Remove</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="row mb-2">
                                            <div class="col-md-5">
                                                <input type="text" name="feature_keys[]" class="form-control" placeholder="Feature name">
                                            </div>
                                            <div class="col-md-5">
                                                <input type="text" name="feature_values[]" class="form-control" placeholder="Feature value">
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger remove-feature">Remove</button>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                <button type="button" class="btn btn-info" id="add-feature">Add Feature</button>
                            </div>


                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7 mb-3">
                                <label for="brand_id"><b>Status</b></label>
                                <div class="form-group">
                                    <div class="" style="border: 1px solid #ccc">
                                        <select name="is_active" class="form-control show-tick">
                                            <option value="1" {{ old('is_active', isset($pricePlan) ? $pricePlan->is_active : '') == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('is_active', isset($pricePlan) ? $pricePlan->is_active : '') == 0 ? 'selected' : '' }}>DeActive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-8 col-xs-7">
                                <button type="submit"
                                        class="btn btn-raised btn-primary m-t-15 waves-effect">UPDATE</button>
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
        document.getElementById('add-feature').addEventListener('click', function () {
            let group = document.createElement('div');
            group.classList.add('row', 'mb-2');
            group.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="feature_keys[]" class="form-control" placeholder="Feature name">
                </div>
                <div class="col-md-5">
                    <input type="text" name="feature_values[]" class="form-control" placeholder="Feature value">
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger remove-feature">Remove</button>
                </div>
            `;
            document.getElementById('feature-group').appendChild(group);
        });

        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-feature')) {
                e.target.closest('.row').remove();
            }
        });
    </script>
@endpush


