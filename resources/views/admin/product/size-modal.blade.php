<div class="modal fade" id="create-size" tabindex="-1" role="dialog" aria-labelledby="create-size-label"
     aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="create-size-label">سایز جدید</h5>
            </div>
            <div class="modal-body">
                <form action="" method="post" onsubmit="createSize(); return false;">
                    @csrf
                    <div class="form-group">
                        <label class="col-form-label">نام سایز (مثلاً 52 یا 3XL):</label>
                        <input type="text" class="form-control" name="name" maxlength="20">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary ml-2" data-dismiss="modal">بستن</button>
                <button type="button" class="btn btn-primary" onclick="createSize();">ثبت</button>
            </div>
        </div>
    </div>
</div>
