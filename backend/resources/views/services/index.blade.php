@extends('layouts.app')

@section('content')
    <div class="content-wrapper">
        <div class="blue-background">
            <div class="col-sm-12">
                <text id="headingsoftop" class="text-left">
                    <i class="bi bi-person-workspace"></i> What Do You Want ?
                </text>
            </div>
        </div><br>

        <div class="white-background-div">
            @include('services.partials.styles')

            <div class="container">
                <div class="row mt-5">
                    @if($category)
                        <div class="col-12 mb-3">
                            <a href="{{ route('services.index') }}">All service categories</a>
                            <h2>{{ $category->title }}</h2>
                        </div>
                    @endif
                    @foreach($services as $service)
                        <div class="col-md-4 mb-4">
                            <div class="container-1">
                                @php
                                    $hasSubServices = $service->children->isNotEmpty();
                                    $target = $hasSubServices
                                        ? route('services.index', ['category' => $service->id])
                                        : route('client-info.create', ['service' => $service->id]);
                                @endphp
                                <a href="{{ $target }}">
                                    <div class="flipper-container">
                                        <div class="flipper">
                                            <div class="front">
                                                <img src="{{ $service->image_url }}" alt="{{ $service->title }}">
                                                <p class="text-center">
                                                    {{ $service->title }}{{ $hasSubServices ? ' (view sub-services)' : '' }}</p>
                                            </div>
                                            <div class="back">
                                                <h4 class="text-center" style="margin-top:-60px;">{{ $service->title }}</h4>
                                                <ul class="text-left"
                                                    style="list-style-type: disc; padding-left:10px; color:black; margin-top:15px;">
                                                    @foreach($service->features as $feature)
                                                        <li><strong>.</strong> {{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                                <h4 class="text-center"
                                                    style="margin-top:-50px!important; font-size:20px!important;">
                                                    {{ $service->description }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    @endforeach
                    @if($category && $services->isEmpty())
                        <div class="col-12">No active sub-services are available in this category.</div>
                    @endif
                </div>
            </div>
            <br><br><br>
        </div>
    </div>
@endsection