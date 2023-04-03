<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <h3 id="title-modal"></h3>
                    <p id="ket-modal"></p>
                </div>
                {{-- content start here --}}
                <div class="card invoice-preview-card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between p-sm-3 p-0">
                            <div class="mb-xl-0 mb-4">
                                <div class="d-flex svg-illustration mb-3 gap-2">
                                    <img class="img-fluid" src="{{ asset('assets/img/logo/logo-uiii.png') }}" style="max-width:300px">
                                </div>
                            </div>
                            <div>
                                <h4 id="invoice_number"></h4>
                                <div class="mb-2">
                                    <span class="me-1">Tanggal Pesan :</span>
                                    <span class="fw-semibold" id="tanggal_pesan"></span>
                                </div>
                                <div>
                                    <span class="me-1">Status :</span>
                                    <span id="status"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                        <div class="row p-sm-3 p-0">
                            <div class="col-xl-6 col-md-12 col-sm-5 col-12 mb-xl-0 mb-md-4 mb-sm-0 mb-4">
                                <h6 class="pb-2">Invoice To:</h6>
                                <p class="mb-1" id="user_name"></p>
                                <p class="mb-1" id="nrp"></p>
                                <p class="mb-1" id="unit"></p>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table border-top m-0">
                            <thead>
                            <tr>
                                <th>Nama Barang</th>
                                <th>Kategori Barang</th>
                                <th>Tipe Barang</th>
                                <th>Qty</th>
                                <th>Satuan</th>
                            </tr>
                            </thead>
                            <tbody id="items">
                                
                            </tbody>
                        </table>
                    </div>
                </div>
                {{-- content end here --}}
                <div class="text-end">
                    <a class="btn btn-outline-danger" id="print"><i class="fas fa-file-pdf"></i></a>
                    <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal" aria-label="Close">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>