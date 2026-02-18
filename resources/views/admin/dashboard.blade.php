@extends('admin.layouts.app')

@section('admin_content')
    <div class="block-header">
        <div class="row">
            <div class="col-lg-7 col-md-6 col-sm-12">
                <h2>Dashboard
                    <small class="text-muted">Welcome to {{ $website_setting->website_title }} Dashboard</small>
                </h2>
            </div>
            <div class="col-lg-5 col-md-6 col-sm-12">
                <ul class="breadcrumb float-md-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="zmdi zmdi-home"></i> {{ $website_setting->website_title }} </a></li>
                    <li class="breadcrumb-item active">{{ auth()->user()->system_admin}} Dashboard</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row clearfix">

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalBranch }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00ced1" readonly>
                        <a href="{{ route('branch.index') }}"><h6 class="m-t-20">Total Branch</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalTeam }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00ced1" readonly>
                        <a href="{{ route('team.index') }}"><h6 class="m-t-20">Team Member</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalServices }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00ced1" readonly>
                        <a href="{{ route('service.index') }}"><h6 class="m-t-20">Total Service</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalSubscribers }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00ced1" readonly>
                        <a href="{{ route('subscriber.index') }}"><h6 class="m-t-20">Total Subscriber</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalMessages }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00adef" readonly>
                        <a href="{{ route('sendus.index') }}"><h6 class="m-t-20">Total Massage</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalReviews }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00adef" readonly>
                        <a href="{{ route('review.index') }}"><h6 class="m-t-20">Total Reviews</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $allBlogs }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00adef" readonly>
                        <a href="{{ route('blog.index') }}"><h6 class="m-t-20">Total Blogs</h6></a>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 col-sm-12 text-center">
                <div class="card tasks_report">
                    <div class="body">
                        <input type="text" class="knob" value="{{ $totalJob }}" data-width="80" data-height="80" data-thickness="0.3" data-fgColor="#00adef" readonly>
                        <a href="{{ route('career.index') }}"><h6 class="m-t-20">Total Job Circular</h6></a>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection

