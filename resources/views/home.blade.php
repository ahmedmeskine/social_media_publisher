@extends('layouts.general')
@section('title')
    Accueil
@endsection

@section('page_description')
@endsection

@section('css')
@endsection

@section('content')
    <!-- Hero Section -->
    <gen-dpp></gen-dpp>

    <!-- Videos Section -->
    <section class="videos-section">
        <div class="container-xl">
            <div class="section-title">
                <h2 class="mb-3">Vos vidéos générées</h2>
                <p class="mb-5">
                    Retrouvez ici toutes les vidéos créées automatiquement à partir de vos produits
                </p>
            </div>
            <liste-videos></liste-videos>
        </div>
    </section>
@endsection

@section('script')
@endsection
