<dialog id="edit-address" class="m-auto max-h-[92vh] w-[min(94vw,40rem)] overflow-y-auto rounded-3xl bg-white p-0 shadow-lift backdrop:bg-ink-900/60">
    <form action="" method="post" class="sp p-5 sm:p-6">
        @csrf
        @method('PATCH')

        <h4 class="mb-5 flex items-center justify-between gap-3 text-lg font-black text-ink-900">
            ویرایش آدرس
            <button type="button" class="close-modal grid h-9 w-9 place-items-center rounded-full bg-ink-100 text-ink-600 hover:bg-ink-200" aria-label="بستن" onclick="this.closest('dialog').close();"><x-icon name="x" class="h-4 w-4"/></button>
        </h4>

        @include('buystep2.address-fields', ['p' => 'edit-'])
    </form>
</dialog>

<script>

    var editAddressWindow = document.getElementById('edit-address');

    /*Get address errors from Laravel and if error exists, show the window again with the errors*/
    var editAddressErrors = {!! json_encode(session('edit_address_errors')) !!};
    if (editAddressErrors) {
        $(editAddressWindow).find('form').attr('action', '/addresses/{{ (int) session('address_id') }}');
        editAddressWindow.showModal();
    }

    /* Select an option by value; if the list does not contain it (yet), add it so the saved value is still kept */
    function selectOrAdd(select, value, text) {
        if (select.find('option').filter(function () { return this.value === value; }).length === 0) {
            select.append($('<option>').val(value).text(text));
        }
        select.val(value);
    }

    function editAddress(addressID) {

        var url = '/addresses/' + addressID + '/edit';

        $.get(url, {}, function (msg) {

            var name = msg['name'].split('-');
            var editModal = $(editAddressWindow);

            editModal.find('input[name = first_name]').val(replaceDigits(name[0]));
            editModal.find('input[name = last_name]').val(replaceDigits(name[1]));
            editModal.find('input[name = mobile]').val(replaceDigits(msg['mobile']));
            if (msg['phone'] !== null) {
                editModal.find('input[name = area_code]').val(replaceDigits(msg['area_code']));
                editModal.find('input[name = phone]').val(replaceDigits(msg['phone']));
            }
            editModal.find('textarea[name = address]').val(replaceDigits(msg['address']));
            editModal.find('input[name = postal_code]').val(replaceDigits(msg['postal_code']));

            /* Preselect the saved province and city */
            var state = String(msg['state']);
            var city = String(msg['city']);
            var stateSelect = $('#edit-state');
            var citySelect = $('#edit-city');

            selectOrAdd(stateSelect, state, msg['state_name']);
            $('#edit-state-name').val(msg['state_name']);

            ldMenu(state, 'edit-city');
            selectOrAdd(citySelect, city, msg['city_name']);
            $('#edit-city-name').val(msg['city_name']);

            editAddressWindow.showModal();

        }, 'json').fail(function () {
            Swal.fire({icon: 'error', title: 'خطا', text: 'اطلاعات آدرس دریافت نشد. لطفاً دوباره تلاش کنید.', confirmButtonText: 'باشه'});
        });
    }


    /*Frotel State and City Choose*/
    loadOstan('edit-state');

    /*Set City text in hidden input*/
    $('#edit-city').change(function () {
        $('#edit-city-name').val($(this).find('option:selected').text());
    });

</script>
