@extends('layouts.app')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <div class="row g-4">

            {{-- Card Component (Reusable Style) --}}
            @php
                $cards = [
                    [
                        'title' => 'Jumlah Pasien Rawat Jalan',
                        'count' => $jumlah_pasien_rajal,
                        'route' => route('rajal'),
                        'color' => 'primary',
                        'image' => 'dashboard/ic_rajal.png',
                    ],
                    // [
                    //     'title' => 'Pasien Rawat Inap',
                    //     'count' => $jumlah_pasien_ranap ?? 0,
                    //     'route' => route('ranap'),??
                    //     'color' => 'success',
                    //     'image' => 'dashboard/ic_ranap.png',
                    // ],
                    [
                        'title' => 'Jumlah Obat Tindakan',
                        'count' => $jumlah_obat_tindakan,
                        'route' => route('obat-tindakan'),
                        'color' => 'warning',
                        'image' => 'dashboard/ic_obat_tindakan.png',
                    ],
                ];
            @endphp

            @foreach ($cards as $card)
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <a href="{{ $card['route'] }}" class="text-decoration-none text-reset">
                        <div class="card shadow-sm border-0 h-100 transition-hover">
                            <div class="card-body d-flex justify-content-between align-items-center">
                                <div>
                                    <h5 class="card-title mb-3 text-{{ $card['color'] }} fw-semibold">
                                        {{ $card['title'] }}
                                    </h5>
                                    <h2 class="fw-bold">{{ $card['count'] }}</h2>
                                </div>
                                {{-- <div class="ms-3">
                                    <img src="{{ asset('assets/assets/img/' . $card['image']) }}" alt="{{ $card['title'] }}"
                                        class="img-fluid" style="max-width: 80px;" />
                                </div> --}}
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
    </div>

    <style>
        .transition-hover {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .transition-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
@endsection
