@extends('layouts.app')

@section('content')
<h1>Hechizos</h1>

@foreach ($spells as $spell)
<div class="card">
  <h2>{{ $spell['name'] }}</h2>
  <p><strong>Efecto:</strong> {{ $spell['description'] }}</p>
</div>
@endforeach

<a href="{{ route('characters.index') }}">← Volver a personajes</a>
@endsection