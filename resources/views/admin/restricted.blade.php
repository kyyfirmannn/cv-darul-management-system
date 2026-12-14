@extends('admin.layouts.app')

@section('title', 'Akses Dibatasi')

@section('content')
  <x-admin.access-denied
    :title="$restrictedTitle . ' — Akses Tidak Diizinkan'"
    :role-name="$roleMeta['short_label']"
  />
@endsection
