@extends('layouts.dashboard')

@section('breadcrumbs')
    <x-layouts.dashboard-breadcrumbs :breadcrumbs="[['label' => __('Dashboard'), 'url' => route('dashboard.index')]]" :pageName="__('Dashboard')" />
@endsection
@section('content')

@endsection
