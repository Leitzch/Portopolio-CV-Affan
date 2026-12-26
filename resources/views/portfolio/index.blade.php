@extends('layouts.app')

@section('content')
  <!-- Header ringkas khusus saat Cetak / Simpan PDF CV (A4) -->
  <div class="print-header print-only">
    <span><strong>Email:</strong> Affanfebriantanjung03@gmail.com</span>
    <span><strong>Tel:</strong> +62 888-0819-518</span>
    <span><strong>{{ $isEn ? 'Location' : 'Domisili' }}:</strong> {{ $isEn ? 'Cibitung, Bekasi Regency, Indonesia' : 'Cibitung, Kab. Bekasi, Indonesia' }}</span>
    <span><strong>LinkedIn:</strong> https://www.linkedin.com/in/affan-febriantanjung-66b27428b</span>
  </div>

  {{-- Setiap bagian UI dipisah rapi per file di resources/views/portfolio/partials/ --}}
  @include('portfolio.partials.hero')
  @include('portfolio.partials.about')
  @include('portfolio.partials.experience')
  @include('portfolio.partials.projects')
  @include('portfolio.partials.skills')
  @include('portfolio.partials.education')
  @include('portfolio.partials.contact')
@endsection
