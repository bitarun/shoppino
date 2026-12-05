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

    {{-- Fix: select2 dropdown search box overflowing the dropdown (all admin selects) --}}
    <style>
        .select2-container { max-width: 100%; }
        .select2-dropdown {
            box-sizing: border-box !important;
            overflow: hidden;
            direction: rtl;
            text-align: right;
        }
        .select2-container--default .select2-search--dropdown {
            box-sizing: border-box !important;
            display: block;
            width: 100%;
            padding: 6px !important;
            margin: 0 !important;
        }
        .select2-container--default .select2-search--dropdown .select2-search__field {
            box-sizing: border-box !important;
            display: block;
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            direction: rtl;
            text-align: right;
        }
        .select2-results { box-sizing: border-box; width: 100%; }
        .select2-results__options { margin: 0; padding: 0; }
    </style>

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

