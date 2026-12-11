@extends('layouts.app')

@section('title', app()->getLocale() === 'fil' ? 'Tungkol sa Sistema' : 'About')

@push('styles')
<style>
    .about-page {
        max-width: 1120px;
        margin: 0 auto;
    }

    .about-introduction {
        max-width: 820px;
        margin: 0 auto;
        text-align: center;
    }

    .about-heading {
        color: #245C36;
        font-weight: 700;
    }

    .about-card {
        height: 100%;
        border: 0;
        border-radius: 12px;
        background: #FFFFFF;
        box-shadow: 0 4px 18px rgba(36, 92, 54, 0.08);
    }

    .about-card-body {
        padding: 28px;
    }

    .about-icon {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 50%;
        background: #E5F0E7;
        color: #245C36;
        font-size: 1.35rem;
    }

    .about-card-title {
        color: #245C36;
        font-weight: 700;
    }

    .about-card-text {
        color: #4d5b51;
        line-height: 1.75;
    }

    .about-mandate {
        background: #FFFFFF;
    }

    @media (max-width: 767.98px) {
        .about-card-body {
            padding: 22px 20px;
        }

        .about-card-header {
            align-items: flex-start !important;
        }
    }
</style>
@endpush

@section('content')
<div class="about-page py-4 py-lg-5">
    <div class="about-introduction mb-4">
        <h1 class="about-heading h2 mb-3">
            @if (app()->getLocale() === 'fil')
                Tungkol sa Sistema
            @else
                About the System
            @endif
        </h1>
        <p class="text-muted mb-2">
            @if (app()->getLocale() === 'fil')
                Ang Agricultural Assistance Request and Distribution Management System ay isang web-based na aplikasyon na binuo para sa Tanggapan ng Agrikultura ng Lungsod ng Lipa upang suportahan ang pamamahala ng mga programa para sa tulong pang-agrikultura, mga talaan ng magsasaka, mga kahilingan para sa serbisyo, imbentaryo, at mga aktibidad sa pamamahagi.
            @else
                The Agricultural Assistance Request and Distribution Management System is a web-based application developed for the Lipa City Agriculture Office to support the management of agricultural assistance programs, farmer records, service requests, inventory, and distribution activities.
            @endif
        </p>
        <p class="text-muted mb-0">
            @if (app()->getLocale() === 'fil')
                Layunin ng sistema na mapabuti ang paghahatid at pamamahala ng mga serbisyong pang-agrikultura sa pamamagitan ng pagbibigay ng sentralisadong plataporma para sa mga kawani ng tanggapan at magsasaka upang pamahalaan ang mga kahilingan, subaybayan ang progreso ng aplikasyon, at itala ang tulong pang-agrikultura at mga talaan ng pamamahagi.
            @else
                The system aims to improve the delivery and management of agricultural services by providing a centralized platform for office personnel and Farmers to manage requests, monitor application progress, and keep track of agricultural assistance and distribution records.
            @endif
        </p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <article class="card about-card">
                <div class="card-body about-card-body">
                    <div class="d-flex align-items-center gap-3 mb-3 about-card-header">
                        <div class="about-icon" aria-hidden="true">
                            <i class="bi bi-eye"></i>
                        </div>
                        <h2 class="about-card-title h4 mb-0">
                            {{ app()->getLocale() === 'fil' ? 'Pangitain' : 'Our Vision' }}
                        </h2>
                    </div>
                    <p class="about-card-text mb-0">
                        @if (app()->getLocale() === 'fil')
                            Isang matatag, napapanatili, at makabagong sektor ng Agrikultura at Pangisdaan sa Lungsod ng Lipa.
                        @else
                            A resilient, sustainable and modern Agriculture and Fishery sector in the City of Lipa.
                        @endif
                    </p>
                </div>
            </article>
        </div>

        <div class="col-md-6">
            <article class="card about-card">
                <div class="card-body about-card-body">
                    <div class="d-flex align-items-center gap-3 mb-3 about-card-header">
                        <div class="about-icon" aria-hidden="true">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h2 class="about-card-title h4 mb-0">
                            {{ app()->getLocale() === 'fil' ? 'Misyon' : 'Our Mission' }}
                        </h2>
                    </div>
                    <p class="about-card-text mb-0">
                        @if (app()->getLocale() === 'fil')
                            Bigyang-kakayahan ang mga magsasaka, mangingisda, at stakeholder para sa mas mahusay na agrikultura sa pamamagitan ng mabisa at mahusay na paghahatid ng mga Serbisyong Pang-ekstensyon sa Agrikultura habang nakakamit ang Seguridad sa Pagkain.
                        @else
                            Enabling Farmers, Fisherfolks and Stakeholders for a better Agriculture through effective and efficient delivery of Agricultural Extension Services while attaining Food Security.
                        @endif
                    </p>
                </div>
            </article>
        </div>
    </div>

    <article class="card about-card about-mandate">
        <div class="card-body about-card-body">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="about-icon" aria-hidden="true">
                    <i class="bi bi-shield-check"></i>
                </div>
                <h2 class="about-card-title h4 mb-0">
                    {{ app()->getLocale() === 'fil' ? 'Mandato' : 'Our Mandate' }}
                </h2>
            </div>
            <p class="about-card-text mb-0">
                @if (app()->getLocale() === 'fil')
                    Pangunahing responsable ang Kagawaran sa pagpapatupad ng mga Programa, Proyekto at Gawain sa Agrikultura, Pangisdaan, at Agrikultura at Biosistema upang makamit ang Seguridad sa Pagkain at mapabuti ang buhay ng aming mga nasasakupan.
                @else
                    The Department is Primarily responsible for the implementation of Agricultural, Fisheries and Agricultural &amp; Biosystems Programs, Projects and Activities to attain Food Security and Improve Lives of our Constituents.
                @endif
            </p>
        </div>
    </article>
</div>
@endsection
