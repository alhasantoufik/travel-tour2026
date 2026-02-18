<!-- Start Page Banner Area -->
<style>
    /* Job Card */
    .job-card {
        border: 1px solid rgba(44, 170, 193, 0.25);
        border-radius: 8px;
        padding: 25px;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(44, 170, 193, 0.1);
    }

    .job-card h4 {
        color: var(--theme-color);
        font-weight: 600;
    }

    .job-card strong {
        color: #333;
    }

    /* Apply Button */
    .apply-btn {
        background-color: var(--theme-color);
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    .apply-btn:hover {
        background-color: #2395a9;
        color: #ffffff;
    }
</style>
<div class="page-banner-area pt-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="single-page-banner-content">
                    <h1>Career</h1>
                    <ul class="breadcrumb justify-content-center">
                        <li>
                            <a href="{{ route('home') }}">Home</a>
                        </li>
                        <li>Career</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Page Banner Area -->

<!-- career -->

<!-- Benefits Section -->

<!-- Job Listings -->
<section class="container my-5">
    <h2 class="mb-4 text-center">Current Openings</h2>
    @foreach ($careers as $career)
        <div class="job-card" style="margin-top: 40px">
            <h4 style="margin-bottom: 15px">{{ $career->job_title }}</h4>
            <p style="margin-bottom: 15px">
                <strong>Location:</strong> {{ $career->location }} | <strong>Type:</strong> {{ $career->job_type }} |
                <strong>Salary:</strong> {{ $career->salary }}
            </p>
            <p style="margin-bottom: 15px">
                {!! $career->description !!}
            </p>
            <a href="{{ route('career-detail', $career->id) }}" class="btn apply-btn">Job Detail</a>
        </div>
    @endforeach
</section>
