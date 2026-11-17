@component('admin.layouts.content')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="adm-page-head">
        <h1 class="adm-page-title">داشبورد</h1>
    </div>

    <div class="adm-stats">
        <div class="adm-stat">
            <span class="ic o"><x-icon name="receipt" class="h-6 w-6"/></span>
            <div><b>{{ number_format(collect($orderStat)->sum()) }}</b><span>سفارش در ۷ روز اخیر</span></div>
        </div>
        <div class="adm-stat">
            <span class="ic"><x-icon name="user-round" class="h-6 w-6"/></span>
            <div><b>{{ number_format(collect($memberStat)->sum()) }}</b><span>عضو جدید در ۷ روز اخیر</span></div>
        </div>
    </div>

    <div class="card adm-chart">
        <div class="card-header" style="padding-right:0;padding-left:0;border:0 !important;">
            <h3 class="card-title">نمودار آمار فروش و عضویت در سایت در ۷ روز اخیر</h3>
        </div>
        <canvas id="myChart"></canvas>
    </div>

    <script>

        const ctx = document.getElementById('myChart');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: [@foreach($dates as $date) '{{ jdate($date)->format('%Y-%m-%d') }}', @endforeach],
                datasets: [{
                    label: 'سفارش‌ها',
                    data: [@foreach($orderStat as $stat) '{{ $stat }}', @endforeach],
                    borderWidth: 3,
                    borderColor: '#6844f0',
                    backgroundColor: 'rgba(104, 68, 240, .12)',
                    pointBackgroundColor: '#6844f0',
                    tension: .35,
                    fill: true,
                }, {
                    label: 'اعضای جدید',
                    data: [@foreach($memberStat as $stat) '{{ $stat }}', @endforeach],
                    borderWidth: 3,
                    borderColor: '#ff7f2a',
                    backgroundColor: 'rgba(255, 127, 42, .10)',
                    pointBackgroundColor: '#ff7f2a',
                    tension: .35,
                    fill: true,
                }

                ]
            },
            options: {
                font: {family: 'Vazirmatn'},
                plugins: {legend: {labels: {font: {family: 'Vazirmatn'}, usePointStyle: true}}},
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0, // تعداد اعشار را صفر قرار دهید
                        }
                    }
                },
            }
        });


    </script>
@endcomponent
