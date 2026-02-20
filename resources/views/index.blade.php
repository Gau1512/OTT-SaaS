@extends('layouts.master')
@section('title') Ottmind @endsection
@section('content')
@component('components.breadcrumb')





@endsection
@section('script')
<script src="{{URL::asset('assets/plugins/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{URL::asset('assets/pages/analytics-index.init.js')}}"></script>
@endsection
