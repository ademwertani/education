@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('body_class', 'admin-dashboard')

@section('content')
<div class="container py-5">
  <h1 class="mb-4">Tableau de bord Admin</h1>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card shadow-sm p-4 text-center">
        <h5>📚 Examens</h5>
        <p>Gérer les examens, corrigés et années.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm p-4 text-center">
        <h5>🌍 Pays</h5>
        <p>Ajouter ou modifier les pays disponibles.</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm p-4 text-center">
        <h5>👥 Utilisateurs</h5>
        <p>Gérer les comptes et les droits d’accès.</p>
      </div>
    </div>
  </div>
</div>
@endsection
