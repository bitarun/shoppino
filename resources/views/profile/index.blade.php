@component('layouts.content')

    <div class="sp">
        <main id="main" class="container pb-12 pt-6">

            @include('profile.info-boxes' , $user)

            <div id="tab-card" class="sp-card mt-6 overflow-hidden">

                <ul id="tab" class="sp-scroll flex overflow-x-auto border-b border-ink-100 px-2 sm:px-4">
                    @foreach([
                        ['messages', 'message-circle', 'پیغام های من'],
                        ['orders', 'package', 'سفارشات من'],
                        ['favorites', 'heart', 'لیست مورد علاقه'],
                        ['reviews', 'award', 'نقدهای من'],
                        ['comments', 'pencil', 'نظرات من'],
                        ['digibon', 'gift', 'دیجی بن های من'],
                        ['giftcards', 'wallet', 'کارت های هدیه من'],
                        ['notifications', 'bell', 'اطلاع رسانی ها'],
                    ] as $tab)
                        <li @if(in_array($tab[0], ['orders', 'favorites', 'digibon', 'comments'])) id="{{ $tab[0] }}" @endif data-tab="{{ $tab[0] }}" class="profile-tab">
                            <x-icon :name="$tab[1]" class="h-5 w-5"/>
                            <p>{{ $tab[2] }}</p>
                        </li>
                    @endforeach
                </ul>

                <div id="tab-window" class="p-4 sm:p-6">

                    @include('profile.my-messages')
                    @include('profile.my-orders')
                    @include('profile.favorite-list')
                    @include('profile.my-reviews')
                    @include('profile.my-comments')
                    @include('profile.my-digibons')
                    @include('profile.my-gift-cards')
                    @include('profile.notifications')

                </div>

            </div>

        </main>
    </div>

    <style>
        .sp .profile-tab { display: flex; flex-shrink: 0; cursor: pointer; align-items: center; gap: .5rem; white-space: nowrap; border-bottom: 3px solid transparent; padding: 1rem .9rem; font-size: .875rem; font-weight: 700; color: #6c7490; transition: color .15s, border-color .15s; }
        .sp .profile-tab:hover { color: #5a35d6; }
        .sp .profile-tab.active { border-bottom-color: #6844f0; color: #5a35d6; }
        .sp .profile-empty td { padding: 2.5rem 1rem; text-align: center; color: #8d94ad; font-weight: 700; }
    </style>

    <script>

        /*Tab*/

        var tabItems = $('#tab').find('li');
        var tabWindows = $('#tab-window').children('section');

        tabItems.click(function () {

            tabItems.removeClass('active');
            $(this).addClass('active');

            tabWindows.addClass('hidden');
            tabWindows.eq($(this).index()).removeClass('hidden');
        });

        var activeTabID = {!! json_encode($activeTab ?? null) !!};
        var activeTabItem = activeTabID ? tabItems.filter('[id="' + String(activeTabID).replace(/[^\w-]/g, '') + '"]') : $();
        (activeTabItem.length ? activeTabItem : tabItems.first()).trigger('click');

    </script>
@endcomponent
