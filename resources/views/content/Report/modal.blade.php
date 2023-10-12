<div class="modal fade" id="codeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <h3 id="title-modal"></h3>
                </div>
                <form id="warehouse-code" action="{{ route('warehouse-codes.store') }}" method="post">
                @csrf
                @method('post')
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label class="form-label">Kode</label>
                        <input type="text" class="form-control" id="code" name="code" placeholder="min: 4, max 5 Digits">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" id="name" name="name">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                      <label class="form-label">Status</label>
                      <select class="form-select select2" name="status" id="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                      </select>
                      <span class="invalid-feedback"></span>
                  </div>
                    <div class="text-end">
                        <button class="btn" id="button" type="submit"></button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
