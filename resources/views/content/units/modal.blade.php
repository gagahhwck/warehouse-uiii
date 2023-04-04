<div class="modal fade" id="unitModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <h3 id="title-modal"></h3>
                    <p id="ket-modal"></p>
                </div>
                <form id="units" action="{{ route('unit.store') }}" method="post">
                @csrf
                @method('post')
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label class="form-label">Nama Satuan Barang</label>
                        <input type="text" class="form-control" id="name" name="unit_name">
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