@extends('layouts.app')

@section('title', 'Choose Service Category | Picera Pro')

@push('styles')
<style>
        body.dashboard-page {
            background: var(--page);
            color: var(--ink);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body.dashboard-page .content-body {
            padding: 0;
        }

        /* ---------- MAIN + GRID ---------- */
        main {
            width: min(1320px, calc(100% - 40px));
            margin: 0 auto;
            padding: clamp(38px, 6vw, 68px) 0 100px;
            /* extra bottom space so footer sits comfortably */
            flex: 1 0 auto;
            /* pushes footer down */
        }

        .intro {
            margin-bottom: 34px;
            text-align: center;
        }

        .intro h1 {
            margin: 0;
            color: var(--ink);
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 750;
            letter-spacing: -.035em;
        }

        .intro p {
            margin: 10px 0 0;
            color: var(--muted);
            font-size: 15px;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 30px;
            /* ← increased gap */
        }

        .service-card {
            position: relative;
            display: block;
            min-height: 260px;
            /* ← slightly taller */
            overflow: visible;
            border: 0;
            border-radius: 14px;
            background: transparent;
            perspective: 1000px;
        }

        .service-flipper {
            position: relative;
            min-height: 260px;
            /* ← matches card */
            transform-style: preserve-3d;
            transition: transform 1.2s;
        }

        .service-card:hover .service-flipper,
        .service-card:focus .service-flipper {
            transform: rotateY(180deg);
        }

        .service-face {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 14px;
            background: var(--surface);
            box-shadow: 0 5px 16px rgba(37, 35, 42, .045);
            backface-visibility: hidden;
        }

        .service-card:hover .service-face,
        .service-card:focus-visible .service-face {
            border-color: #f2a9b7;
            box-shadow: 0 12px 28px rgba(237, 25, 67, .12);
        }

        .service-front {
            z-index: 1;
        }

        .service-back {
            justify-content: center;
            padding: 22px;
            transform: rotateY(180deg);
            background: linear-gradient(145deg, #fff, #fff3f5);
            text-align: center;
        }

        .service-back h2 {
            margin: 0 0 12px;
            color: var(--brand);
            font-size: 18px;
            line-height: 1.3;
        }

        .service-back ul {
            margin: 0 0 12px;
            padding-left: 20px;
            color: #55515a;
            font-size: 13px;
            line-height: 1.55;
            text-align: left;
        }

        .service-back p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.45;
        }

        .service-art {
            display: grid;
            min-height: 190px;
            /* ← larger art area */
            flex: 1;
            place-items: center;
            overflow: hidden;
            background:
                radial-gradient(circle at 75% 20%, rgba(255, 255, 255, .85) 0 7%, transparent 7.5%),
                linear-gradient(135deg, #fff1f3, #f8dce2);
            color: var(--brand);
        }

        .service-art i {
            display: grid;
            width: 76px;
            /* ← bigger icon bubble */
            height: 76px;
            place-items: center;
            border: 1px solid rgba(237, 25, 67, .13);
            border-radius: 22px;
            background: rgba(255, 255, 255, .76);
            font-size: 30px;
        }

        .service-art img {
            width: 100%;
            height: 190px;
            /* ← image scales with card */
            object-fit: cover;
        }

        .service-title {
            display: flex;
            min-height: 70px;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 17px;
            color: var(--ink);
            font-size: 15px;
            font-weight: 650;
            line-height: 1.35;
        }

        .service-title i {
            flex: 0 0 auto;
            color: var(--brand);
            font-size: 13px;
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 1100px) {
            .service-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 26px;
            }
        }

        @media (max-width: 780px) {
            main {
                padding-bottom: 70px;
            }

            .service-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .service-card,
            .service-flipper {
                min-height: 230px;
            }

            .service-art,
            .service-art img {
                min-height: 155px;
                height: 155px;
            }

            .service-title {
                min-height: 64px;
                padding: 12px;
                font-size: 14px;
            }
        }

        @media (max-width: 480px) {
            main {
                width: calc(100% - 28px);
                padding-bottom: 60px;
            }

            .service-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }
    </style>
@endpush

@section('content')
<main>
        {{-- <div class="intro">
            <h1>Choose Service Category</h1>
            <p>Select a service to get started with your order.</p>
        </div> --}}

        <div class="service-grid">
            @php
                $serviceIcons = [
                    'fa-camera-retro',
                    'fa-house',
                    'fa-box-open',
                    'fa-gem',
                    'fa-images',
                    'fa-user',
                    'fa-wand-magic-sparkles',
                    'fa-clock-rotate-left',
                    'fa-baby',
                    'fa-person',
                    'fa-book-open',
                    'fa-video',
                ];
            @endphp
            @foreach($services as $service)
                @php
                    $hasSubServices = $service->children->isNotEmpty();
                    $target = $hasSubServices
                        ? route('services.index', ['category' => $service->id])
                        : route('client-info.create', ['service' => $service->id]);
                @endphp
                <a class="service-card" href="{{ $target }}" aria-label="{{ $service->title }}">
                    <div class="service-flipper">
                        <div class="service-face service-front">
                            <div class="service-art">
                                @if($service->image && file_exists(public_path('uploads/services/' . $service->image)))
                                    <img src="{{ asset('uploads/services/' . $service->image) }}" alt="">
                                @else
                                    <i class="fa-solid {{ $serviceIcons[$loop->index % count($serviceIcons)] }}"
                                        aria-hidden="true"></i>
                                @endif
                            </div>
                            <div class="service-title">
                                <span>{{ $service->title }}{{ $hasSubServices ? ' · View sub-services' : '' }}</span>
                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                            </div>
                        </div>
                        <div class="service-face service-back">
                            <h2>{{ $service->title }}</h2>
                            @if($service->features)
                                <ul>
                                    @foreach($service->features as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            @endif
                            @if($service->description)
                                <p>{{ $service->description }}</p>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </main>
@endsection