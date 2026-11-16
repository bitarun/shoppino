<dialog id="create-address" class="m-auto max-h-[92vh] w-[min(94vw,40rem)] overflow-y-auto rounded-3xl bg-white p-0 shadow-lift backdrop:bg-ink-900/60">
    <form action="{{ route('addresses.store') }}" method="post" class="sp p-5 sm:p-6">
        @csrf

        <h4 class="mb-5 flex items-center justify-between gap-3 text-lg font-black text-ink-900">
            افزودن آدرس جدید
            <button type="button" class="close-modal grid h-9 w-9 place-items-center rounded-full bg-ink-100 text-ink-600 hover:bg-ink-200" aria-label="بستن" onclick="this.closest('dialog').close();"><x-icon name="x" class="h-4 w-4"/></button>
        </h4>

        @include('buystep2.address-fields', ['p' => ''])
    </form>
</dialog>

<script>

    var createAddress = document.getElementById('create-address');

    /*Frotel State and City Choose*/
    loadOstan('state');

    /*Set City text in hidden input*/
    $('#city').change(function () {
        $('#city-name').val($(this).find('option:selected').text());
    });

    /*Open with a clean form*/
    function openCreateAddress() {
        $(createAddress).find('input[type=text], textarea').val('');
        createAddress.showModal();
    }

    /*Get address errors from Laravel and if error exists, show the window again with the errors (keeps old values)*/
    var addressErrors = {!! json_encode(session('address_errors')) !!};
    if (addressErrors) {
        createAddress.showModal();
    }

</script>
