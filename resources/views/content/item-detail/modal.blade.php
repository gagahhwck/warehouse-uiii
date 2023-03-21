<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <h3 id="title-modal"></h3>
                    <p id="ket-modal"></p>
                </div>
                <form id="detail" action="{{ route('item-detail.store') }}" method="post">
                @csrf
                @method('post')
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label class="form-label">Kode Detil Aset</label>
                        <input type="text" class="form-control" id="sequance_number" name="sequance_number" placeholder="0001-9999">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Detil Aset</label>
                        <input type="text" class="form-control" id="detail_name" name="detail_name">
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

{{-- <div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-l">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-4">
                    <h3>Unggah file</h3>
                </div>
                <form id="inventory" action="{{ route('inventory.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('post')
                    <div class="mb-3">
                        <label class="form-label">Unggah file</label>
                        <input class="form-control" type="file" name="file" id="file">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="text-end">
                        <button class="btn btn-primary" type="submit">Unggah</button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div> --}}