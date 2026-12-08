
@extends('layouts.app')

@section('title', 'Jelajah Literasi | PANGLIMA')

@section('content')

<div class="literacy-journey-page">

    <style>
        .literacy-journey-page {
            --navy: #102b4e;
            --blue: #2878d0;
            --gold: #f4c66a;

            width: 100%;
            max-width: 1500px;
            margin: 0 auto;
            padding: 15px;
        }

        /* AREA PETA */

        .kingdom-map {
            position: relative;
            width: 100%;
            aspect-ratio: 1000 / 1200;
            min-height: 700px;
            overflow: hidden;
            border-radius: 22px;
            isolation: isolate;
            background-color: #b8d8e8;
            background-image:
                linear-gradient(
                    180deg,
                    rgba(16,43,78,.05),
                    rgba(16,43,78,.02)
                ),
                url('/images/panglima/kerajaan-map.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            box-shadow: 0 12px 35px rgba(16,43,78,.18);
        }

        .kingdom-map::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;
            background: linear-gradient(
                180deg,
                rgba(255,255,255,.02),
                transparent 60%,
                rgba(16,43,78,.10)
            );
            pointer-events: none;
        }

        /* JUDUL PETA */

        .map-title {
            position: absolute;
            z-index: 5;
            top: 3%;
            left: 3%;
            width: min(38%, 420px);
            padding: 22px 25px;
            border: 3px solid #c99b48;
            border-radius: 12px 24px 12px 24px;
            background:
                linear-gradient(135deg, #fff3d4, #e9c98d);
            box-shadow:
                0 7px 18px rgba(54,38,15,.25),
                inset 0 0 0 3px rgba(255,255,255,.4);
            color: var(--navy);
        }

        .map-title small {
            display: block;
            color: #9a702d;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .map-title h1 {
            margin: 5px 0 0;
            color: #493016;
            font-family: Georgia, serif;
            font-size: clamp(20px, 3vw, 35px);
            font-weight: 900;
        }

        .map-title p {
            margin: 5px 0 0;
            color: #73532b;
            font-family: Georgia, serif;
            font-size: 12px;
        }

        /* JALAN EMAS */

        .map-road {
            position: absolute;
            inset: 0;
            z-index: 1;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: visible;
        }

        .road-shadow {
            fill: none;
            stroke: rgba(74,45,10,.45);
            stroke-width: 29;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .road-base {
            fill: none;
            stroke: #b77b24;
            stroke-width: 22;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .road-gold {
            fill: none;
            stroke: #ffe49a;
            stroke-width: 13;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .road-light {
            fill: none;
            stroke: #fff8d7;
            stroke-width: 3;
            stroke-dasharray: 12 13;
            stroke-linecap: round;
        }

        /* TITIK PERJALANAN */

        .map-stop {
            position: absolute;
            z-index: 3;
            width: 225px;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .map-stop--penjelajah {
            left: 28%;
            top: 78%;
        }

        .map-stop--cendekia {
            left: 48%;
            top: 57%;
        }

        .map-stop--ksatria {
            left: 68%;
            top: 35%;
        }

        .map-stop--panglima {
            left: 68%;
            top: 13%;
        }

        .stop-card {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            min-width: 190px;
            padding: 8px 15px 10px;
            border: 2px solid var(--gold);
            border-radius: 15px;
            background: linear-gradient(145deg, #173f6d, #102b4e);
            box-shadow:
                0 5px 15px rgba(0,0,0,.3),
                inset 0 0 0 2px rgba(255,255,255,.1);
            color: white;
        }

        .stop-name {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            color: #ffe3a0;
            font-family: Georgia, serif;
            font-size: 19px;
            font-weight: 900;
            white-space: nowrap;
        }

        .stop-symbol {
            font-size: 23px;
        }

        .stop-xp {
            margin-top: 5px;
            padding: 5px 13px;
            min-width: 145px;
            border: 1px solid #b78a3d;
            border-radius: 30px;
            background: #17202c;
            color: #fff;
            font-size: 13px;
            font-weight: 900;
            letter-spacing: .3px;
            box-shadow: inset 0 2px 5px rgba(0,0,0,.4);
        }

        .stop-card.completed {
            border-color: #f8dc83;
            background: linear-gradient(145deg, #98702c, #624319);
        }

        .stop-card.completed .stop-xp {
            color: #ffe49a;
        }

        /* RESPONSIVE TABLET */

        @media (max-width: 900px) {
            .literacy-journey-page {
                padding: 8px;
            }

            .kingdom-map {
                min-height: 620px;
                border-radius: 15px;
            }

            .map-title {
                width: 42%;
                padding: 13px;
            }

            .map-stop {
                width: 175px;
            }

            .stop-card {
                min-width: 155px;
                padding: 7px 9px;
            }

            .stop-name {
                font-size: 15px;
            }

            .stop-symbol {
                font-size: 19px;
            }

            .stop-xp {
                min-width: 125px;
                font-size: 11px;
            }
        }

        /* RESPONSIVE HP */

        @media (max-width: 600px) {
            .literacy-journey-page {
                padding: 4px;
            }

            .kingdom-map {
                aspect-ratio: 3 / 5;
                min-height: 650px;
                border-radius: 12px;
                background-position: center;
            }

            .map-title {
                top: 2%;
                left: 3%;
                width: 55%;
                padding: 9px 11px;
                border-width: 2px;
                border-radius: 9px 15px 9px 15px;
            }

            .map-title small {
                font-size: 7px;
                letter-spacing: 1px;
            }

            .map-title h1 {
                font-size: clamp(15px, 4vw, 21px);
            }

            .map-title p {
                font-size: 9px;
            }

            .map-stop {
                width: 130px;
            }

            .map-stop--penjelajah {
                left: 27%;
                top: 81%;
            }

            .map-stop--cendekia {
                left: 48%;
                top: 59%;
            }

            .map-stop--ksatria {
                left: 72%;
                top: 37%;
            }

            .map-stop--panglima {
                left: 70%;
                top: 15%;
            }

            .stop-card {
                min-width: 125px;
                padding: 6px 7px;
                border-width: 1px;
                border-radius: 10px;
            }

            .stop-name {
                gap: 4px;
                font-size: 12px;
            }

            .stop-symbol {
                font-size: 16px;
            }

            .stop-xp {
                min-width: 105px;
                margin-top: 4px;
                padding: 4px 7px;
                font-size: 10px;
            }
        }

        @media (max-width: 380px) {
            .map-stop {
                width: 115px;
            }

            .stop-card {
                min-width: 112px;
            }

            .stop-name {
                font-size: 11px;
            }

            .stop-xp {
                min-width: 95px;
                font-size: 9px;
            }
        }
    </style>

    @php
        $symbols = [
            'penjelajah' => '🧭',
            'cendekia' => '📖',
            'ksatria' => '⚔️',
            'panglima' => '👑',
        ];
    @endphp

    <section class="kingdom-map">

        {{-- JUDUL PETA --}}
        <div class="map-title">
            <small>PANGLIMA • Kerajaan Literasi</small>
            <h1>Jelajah Literasi</h1>
            <p>Petualangan menuju Panglima Literasi</p>
        </div>

        {{-- JALAN EMAS --}}
        <svg
            class="map-road"
            viewBox="0 0 1000 1200"
            preserveAspectRatio="none"
            aria-hidden="true">

            <path
                class="road-shadow"
                d="M 260 1010
                   C 150 930, 260 850, 350 830
                   C 470 800, 560 750, 480 670
                   C 400 590, 490 510, 620 490
                   C 790 460, 810 370, 690 330
                   C 560 285, 620 190, 720 145" />

            <path
                class="road-base"
                d="M 260 1010
                   C 150 930, 260 850, 350 830
                   C 470 800, 560 750, 480 670
                   C 400 590, 490 510, 620 490
                   C 790 460, 810 370, 690 330
                   C 560 285, 620 190, 720 145" />

            <path
                class="road-gold"
                d="M 260 1010
                   C 150 930, 260 850, 350 830
                   C 470 800, 560 750, 480 670
                   C 400 590, 490 510, 620 490
                   C 790 460, 810 370, 690 330
                   C 560 285, 620 190, 720 145" />

            <path
                class="road-light"
                d="M 260 1010
                   C 150 930, 260 850, 350 830
                   C 470 800, 560 750, 480 670
                   C 400 590, 490 510, 620 490
                   C 790 460, 810 370, 690 330
                   C 560 285, 620 190, 720 145" />
        </svg>

        {{-- EMPAT TITIK PANGKAT --}}
        @foreach ($journeyTracks as $track)

            <div class="map-stop map-stop--{{ $track['track'] }}">

                <div class="stop-card {{ $track['is_completed'] ? 'completed' : '' }}">

                    <div class="stop-name">
                        <span class="stop-symbol">
                            {{ $symbols[$track['track']] ?? '⭐' }}
                        </span>

                        <span>{{ $track['name'] }}</span>
                    </div>

                    <div class="stop-xp">
                        {{ number_format($track['xp'], 0, ',', '.') }}
                        /
                        {{ number_format($track['target_xp'], 0, ',', '.') }}
                        XP
                    </div>

                </div>

            </div>

        @endforeach

    </section>

</div>

@endsection
