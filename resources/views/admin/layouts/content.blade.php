@extends('layouts.master')

@section('content')
    <!-- Font Awesome -->
    <link rel="stylesheet" href="/adminLTE/font-awesome/css/font-awesome.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="/adminLTE/css/adminlte.min.css">
    <!-- bootstrap rtl -->
    <link rel="stylesheet" href="/adminLTE/css/bootstrap-rtl.min.css">
    <!-- template rtl version -->
    <link rel="stylesheet" href="/adminLTE/css/custom-style.css">

    <!-- jQuery -->
    {{--<script src="/adminLTE/jquery/jquery.min.js"></script>--}}
    <!-- Bootstrap 4 -->
    <script src="/adminLTE/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="/adminLTE/js/adminlte.js"></script>
    <!-- AdminLTE for demo purposes -->
    {{--<script src="/adminLTE/js/demo.js"></script>--}}
    <!-- Select2 Plugin -->
    <script src="/adminLTE/select2/select2.full.js"></script>
    <link href="/adminLTE/select2/select2.css" rel="stylesheet">

    {{-- Shoppino admin skin: must stay AFTER the AdminLTE / Bootstrap styles above --}}
    <link rel="stylesheet" href="/css/admin.css">

    <div class="adm">
        <div class="adm-wrap">
            <div class="adm-shell">
                @include('admin.layouts.sidebar')

                <main class="adm-main">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </div>

@endsection

@section('script')
    {{ $script ?? '' }}
@endsection

