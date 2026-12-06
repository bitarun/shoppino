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

    {{-- Mobile / tablet layout for all admin pages --}}
    <style>
        /* the main column must be allowed to shrink, otherwise wide tables/forms stretch the whole page past the screen */
        .adm, .adm-wrap, .adm-shell, .adm-main { min-width: 0; max-width: 100%; }
        .adm-shell > *, .adm-main > *, .adm .row, .adm .row > *, .adm .card, .adm .card-body, .adm .card-header { min-width: 0; max-width: 100%; }
        .adm-main .pagination { flex-wrap: wrap; justify-content: center; }
        .adm img { max-width: 100%; height: auto; }

        /* card header: title on its own row, tools (create button + search) below it, never on top of each other */
        @media (max-width: 991px) {
            .adm .card > .card-header { display: flex !important; flex-wrap: wrap !important; align-items: center !important; justify-content: flex-start !important; gap: .6rem !important; height: auto !important; }
            .adm .card > .card-header::before, .adm .card > .card-header::after { display: none !important; }
            .adm .card > .card-header .card-title { position: static !important; float: none !important; flex: 1 1 100% !important; width: 100% !important; max-width: 100% !important; margin: 0 !important; transform: none !important; }
            .adm .card > .card-header .card-tools { position: static !important; float: none !important; display: flex !important; flex: 1 1 100% !important; flex-wrap: wrap !important; align-items: center !important; gap: .5rem !important; width: 100% !important; max-width: 100% !important; margin: 0 !important; transform: none !important; }
            .adm .card > .card-header .card-tools > * { margin: 0 !important; max-width: 100% !important; }
            .adm .card > .card-header .card-tools form { flex: 1 1 12rem !important; min-width: 0 !important; }
            .adm .card > .card-header .card-tools .input-group { width: 100% !important; max-width: 100% !important; flex-wrap: nowrap !important; }
            .adm .card > .card-header .card-tools .input-group > .form-control { float: none !important; flex: 1 1 auto !important; width: 1% !important; min-width: 0 !important; }
        }

        /* the shop header on admin pages: AdminLTE/Bootstrap restyle .container and labels, which pushed the cart button off the left edge */
        @media (max-width: 1023px) {
            .sp > header > .container { width: 100% !important; max-width: 100% !important; box-sizing: border-box !important; padding-inline: 1rem !important; margin-inline: 0 !important; }
            .sp > header label, .sp > header form { margin-bottom: 0 !important; }
        }

        /* phones: top navigation wraps into rows (nothing hidden off-screen), forms fit the card */
        @media (max-width: 767px) {
            .adm-side { height: auto !important; max-height: none !important; overflow: visible !important; }
            .adm-nav { display: flex !important; flex-wrap: wrap !important; overflow: visible !important; gap: .4rem !important; height: auto !important; }
            .adm-nav > li { flex: 0 0 auto !important; }
            .adm-nav > li:has(.adm-soon), .adm-nav > li:has(hr) { display: none !important; }
            .adm .card-body { padding: 1rem !important; }
            .adm .form-control[class*="col-"], .adm .btn[class*="col-"], .adm .custom-select[class*="col-"] { flex: 0 0 100% !important; width: 100% !important; max-width: 100% !important; margin-inline: 0 !important; box-sizing: border-box !important; }
            .adm .card-body form .form-group { margin-inline: 0 !important; max-width: 100% !important; }
            .adm .card-body form .float-left, .adm .card-body form.float-left { float: none !important; margin-bottom: 1rem; }
            .adm .card-body .btn { max-width: 100%; white-space: normal; }
        }

        /* tables turn into stacked cards on phones (labels are filled from the header row by the script below) */
        @media (max-width: 767px) {
            .adm .card-body.table-responsive:not(.reviews-container) { overflow: visible; padding: .25rem 0 !important; }
            .adm .card-body.table-responsive:not(.reviews-container) > table,
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody { display: block; width: 100%; }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr {
                display: block; margin: .75rem; padding: .35rem 0;
                border: 1px solid #e6e8f2; border-radius: .9rem; background: #fff;
            }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr.adm-head-row { display: none; }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr > td {
                display: block; position: relative; width: auto; min-height: 2rem;
                padding: .45rem .9rem !important; padding-inline-start: 7.5rem !important;
                border: 0 !important; text-align: start; word-break: break-word;
            }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr > td[data-label]::before {
                content: attr(data-label); position: absolute; inset-inline-start: .9rem; top: .5rem;
                width: 6rem; font-size: .75rem; font-weight: 700; color: #8a91aa;
            }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr > td.d-flex { display: flex !important; flex-wrap: wrap; gap: .4rem; }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr > td[colspan] { padding-inline-start: .9rem !important; text-align: center; }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr > td[colspan]::before { display: none; }
            .adm .card-body.table-responsive:not(.reviews-container) > table > tbody > tr > td form { margin: 0; }
        }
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

    <script>
        /* label every table cell with its column title (used by the phone card layout) */
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.adm .card-body.table-responsive:not(.reviews-container) > table').forEach(function (table) {
                if (!table.rows.length) return;
                var head = table.rows[0];
                var labels = Array.prototype.map.call(head.cells, function (c) { return c.textContent.trim(); });
                head.classList.add('adm-head-row');
                Array.prototype.forEach.call(table.rows, function (row, r) {
                    if (r === 0) return;
                    Array.prototype.forEach.call(row.cells, function (cell, i) {
                        if (cell.colSpan > 1 || !labels[i]) return;
                        cell.setAttribute('data-label', labels[i]);
                    });
                });
            });
        });
    </script>

@endsection

@section('script')
    {{ $script ?? '' }}
@endsection

