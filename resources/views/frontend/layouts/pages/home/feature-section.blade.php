    <section class="funfact__area ptb-90 bg-1" data-black-overlay="6">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="funfact__wrap">

                        <!-- Start Single Fact -->
                        @foreach ( $features as $feature)


                        <div class="single__fact__flex">
                            <div class="fact__icon">
                                <i class="flaticon-shape icon"></i>
                            </div>
                            <div class="funfact__count__inner">
                                <div class="fact__count">
                                    <span class="count">94604</span>
                                </div>
                            </div>
                            <div class="fact__title">
                                <h2>{{ $feature->feature_title }}</h2>
                            </div>
                        </div>
                        @endforeach
                        <!-- End Single Fact -->

                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .funfact__wrap {
            display: flex;
            flex-wrap: wrap;
            /* নতুন লাইনে নামতে পারবে */
            justify-content: center;
            /* মাঝখানে থাকবে */
            gap: 80px;
            /* আইটেমের মাঝে gap */
        }

        .single__fact__flex {
            text-align: center;
            flex: 0 0 calc(16.66% - 30px);
            /* 6 items per row */
            max-width: calc(16.66% - 30px);
        }

        /* Tablet */
        @media (max-width: 992px) {
            .single__fact__flex {
                flex: 0 0 calc(33.33% - 30px);
                /* 3 per row */
                max-width: calc(33.33% - 30px);
            }
        }

        /* Mobile */
        @media (max-width: 576px) {
            .single__fact__flex {
                flex: 0 0 calc(50% - 20px);
                /* 2 per row */
                max-width: calc(50% - 20px);
            }
        }
    </style>