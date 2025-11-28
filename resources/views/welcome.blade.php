@extends('layouts.app')

@section('content')
    <div class="col-xxl-12 order-xxl-0 order-first">
        <div class="d-flex flex-column h-100">
            <div class="row h-100">
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                        <i class="ri-money-dollar-circle-fill align-middle"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-bold fs-13 text-muted mb-1">Total Invested</p>
                                    <h4 class=" mb-0">$<span class="counter-value" data-target="2390.68">2,390.68</span>
                                    </h4>
                                </div>
                                <div class="flex-shrink-0 align-self-end">
                                    <span class="badge bg-success-subtle text-success"><i
                                            class="ri-arrow-up-s-fill align-middle me-1"></i>6.24 %<span> </span></span>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                        <i class="ri-arrow-up-circle-fill align-middle"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-bold fs-13 text-muted mb-1">Total Change</p>
                                    <h4 class=" mb-0">$<span class="counter-value" data-target="19523.25">19,523.25</span>
                                    </h4>
                                </div>
                                <div class="flex-shrink-0 align-self-end">
                                    <span class="badge bg-success-subtle text-success"><i
                                            class="ri-arrow-up-s-fill align-middle me-1"></i>3.67 %<span> </span></span>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
                <div class="col-lg-4 col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm flex-shrink-0">
                                    <span class="avatar-title bg-light text-primary rounded-circle fs-3">
                                        <i class="ri-arrow-down-circle-fill align-middle"></i>
                                    </span>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="text-uppercase fw-bold fs-13 text-muted mb-1">Day Change</p>
                                    <h4 class=" mb-0">$<span class="counter-value" data-target="14799.44">14,799.44</span>
                                    </h4>
                                </div>
                                <div class="flex-shrink-0 align-self-end">
                                    <span class="badge bg-danger-subtle text-danger"><i
                                            class="ri-arrow-down-s-fill align-middle me-1"></i>4.80 %<span> </span></span>
                                </div>
                            </div>
                        </div><!-- end card body -->
                    </div><!-- end card -->
                </div><!-- end col -->
            </div><!-- end row -->
        </div>
    </div>
@endsection
