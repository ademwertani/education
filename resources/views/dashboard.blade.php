{{-- resources/views/dashboard.blade.php --}}
@extends('layouts.app')

@section('title','Tableau de bord')
@section('body_class','dashboard-page')

@section('content')
  <div class="container py-4">
    <h1 class="h3 mb-4">Bienvenue, {{ auth()->user()->name ?? 'Utilisateur' }}</h1>
    {{-- contenu dashboard --}}
  </div>
@endsection
