<div class="modal fade" id="bannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content bg-body">
            <div class="modal-body">
                <div class="text-center mb-2">
                    <h3 id="title-modal"></h3>
                    <p id="ket-modal"></p>
                </div>
                <form id="banner" action="{{ api_url('/content-warehouse') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    @method('post')
                    <input type="hidden" name="id" id="id">
                    <div class="mb-1">
                        <label class="form-label">Preview Banner</label>
                        <img class="img-preview img-fluid">
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Upload Banner</label>
                        {{-- <input class="form-control" type="file" name="image" id="image"
                            onchange="previewImage()"> --}}
                            <input class="form-control" type="file" name="attachments[0][file]" id="image"
                            accept="image/jpeg, image/png, image/jpg" onchange="previewImage()">
                          <input type="hidden" name="attachments[0][name]" value="image">
                          <input type="hidden" name="attachments[0][path]" value="/logistic/banner">
                        <small class="text-danger">*banner must 1380x365 pixel</small>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-1">
                        <label class="form-label">Link (optional)</label>
                        <input type="text" class="form-control" name="link" id="link">
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Active</label>
                        <select class="form-select" id="active" name="active">
                            <option value="0">ON</option>
                            <option value="1">OFF</option>
                        </select>
                        <span class="invalid-feedback"></span>
                    </div>
                    <div class="text-end">
                        <button class="btn" id="button" type="submit"></button>
                        <button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal"
                            aria-label="Close">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
