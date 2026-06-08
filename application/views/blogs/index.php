
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Blogs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet"/>
    <style>
        body { background: #f4f6fb; font-family: 'DM Sans', sans-serif; }
        .dashboard-card {
            background: #fff;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            margin-top: 30px;
        }
        .table thead th {
            background: #1a3a5c;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.3px;
        }
        .table tbody tr:hover { background: #f0f4ff; }
        .blog-img {
            width: 60px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
        .img-preview-wrap {
            margin-top: 8px;
        }
        .img-preview-wrap img {
            width: 80px;
            height: 70px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #dee2e6;
        }
    </style>
</head>
<body>
 
<div class="container-fluid px-4">
    <div class="dashboard-card">
 
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold mb-0">Blogs</h4>
            <button class="btn btn-primary" onclick="openAddModal()">
                + Add Blog
            </button>
        </div>
 
        <div class="table-responsive">
            <table class="table align-middle table-striped" id="blogTable">
                <thead>
                    <tr>
                        <th width="60">#</th>
                        <th width="100">Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th width="160" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
 
    </div>
</div>
 
<!-- Add / Edit Modal -->
<div class="modal fade" id="blogModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Blog</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="blog_id"/>
 
                <div class="mb-3">
                    <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                    <input type="text" id="title" class="form-control" placeholder="Enter title"/>
                    <div class="text-danger small mt-1" id="title_error"></div>
                </div>
 
                <div class="mb-3">
                    <label class="form-label fw-semibold">Image</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*" onchange="previewImage(this)"/>
                    <div class="text-danger small mt-1" id="image_error"></div>
                    <!-- Image Preview (for edit: show current image) -->
                    <div class="img-preview-wrap" id="imgPreviewWrap" style="display:none;">
                        <img id="imgPreview" src="" alt="Preview"/>
                        <button type="button" class="btn btn-sm btn-outline-danger ms-2 mt-1" onclick="removeImage()">Remove</button>
                    </div>
                </div>
 
                <div class="mb-3">
                    <label class="form-label fw-semibold">Description <span class="text-danger">*</span></label>
                    <textarea id="description" class="form-control" rows="4" placeholder="Enter description"></textarea>
                    <div class="text-danger small mt-1" id="description_error"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveBtn" onclick="saveBlog()">Save</button>
            </div>
        </div>
    </div>
</div>
 
<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-body text-center py-4">
                <p class="mt-2 mb-1 fw-bold fs-5">🗑️ Delete Blog?</p>
                <p class="text-muted small">This action cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger btn-sm" id="confirmDeleteBtn">Delete</button>
            </div>
        </div>
    </div>
</div>
 
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
 
<script>
    // ✅ Base URL - CI base_url
    var BASE_URL = '<?php echo base_url("/blogs"); ?>';
    var SITE_URL = '<?php echo base_url(); ?>';
    var table;
    var deleteId = null;
 
    $(document).ready(function () {
 
        // ✅ DataTable - list_ajax call
        table = $('#blogTable').DataTable({
            processing: true,
            serverSide: false,
            ajax: {
                url: BASE_URL + '/list_ajax',
                type: 'GET',
                dataSrc: 'data'
            },
            columns: [
                {
                    data: null,
                    render: function (data, type, row, meta) {
                        return meta.row + 1;
                    }
                },
                {
                    // ✅ Image column — show image from uploads folder
                    data: 'image',
                    render: function (image) {
                        if (image) {
                            return `<img src="${SITE_URL}${image}" class="blog-img" alt="Blog Image" onerror="this.src='https://via.placeholder.com/60x50?text=No+Img'"/>`;
                        }
                        return `<img src="https://via.placeholder.com/60x50?text=No+Img" class="blog-img" alt="No Image"/>`;
                    },
                    orderable: false
                },
                { data: 'title' },
                {
                    data: 'description',
                    render: function (data) {
                        return data.length > 80 ? data.substring(0, 80) + '...' : data;
                    }
                },
                {
                    data: 'id',
                    className: 'text-center',
                    render: function (id) {
                        return `
                            <button class="btn btn-sm btn-warning me-1" onclick="openEditModal(${id})">✏️</button>
                            <button class="btn btn-sm btn-danger" onclick="confirmDelete(${id})">🗑️</button>
                        `;
                    },
                    orderable: false
                }
            ],
            language: {
                emptyTable: "No blogs found.",
                processing: "Loading...",
            }
        });
 
    });
 
    // ✅ Image preview on file select
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#imgPreview').attr('src', e.target.result);
                $('#imgPreviewWrap').show();
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
 
    // ✅ Remove selected image
    function removeImage() {
        $('#image').val('');
        $('#imgPreview').attr('src', '');
        $('#imgPreviewWrap').hide();
    }
 
    // ✅ Form clear
    function clearForm() {
        $('#blog_id').val('');
        $('#title').val('').removeClass('is-invalid');
        $('#description').val('').removeClass('is-invalid');
        $('#image').val('');
        $('#imgPreview').attr('src', '');
        $('#imgPreviewWrap').hide();
        $('#title_error').text('');
        $('#description_error').text('');
        $('#image_error').text('');
    }
 
    // ✅ Show errors
    function showErrors(errors) {
        if (errors.title) {
            $('#title').addClass('is-invalid');
            $('#title_error').text(errors.title);
        }
        if (errors.description) {
            $('#description').addClass('is-invalid');
            $('#description_error').text(errors.description);
        }
        if (errors.image) {
            $('#image_error').text(errors.image);
        }
    }
 
    // ✅ Add modal open
    function openAddModal() {
        clearForm();
        $('#modalTitle').text('Add Blog');
        $('#saveBtn').text('Save');
        $('#blogModal').modal('show');
    }
 
    // ✅ Edit modal open — also show current image in preview
    function openEditModal(id) {
        clearForm();
        $.get(BASE_URL + '/edit/' + id, function (res) {
            if (res.status === 'success') {
                $('#modalTitle').text('Edit Blog');
                $('#saveBtn').text('Update');
                $('#blog_id').val(res.data.id);
                $('#title').val(res.data.title);
                $('#description').val(res.data.description);
 
                // ✅ Show existing image in preview
                if (res.data.image) {
                    $('#imgPreview').attr('src', SITE_URL + res.data.image);
                    $('#imgPreviewWrap').show();
                }
 
                $('#blogModal').modal('show');
            }
        });
    }
 
    // ✅ Save / Update
    function saveBlog() {
        var id  = $('#blog_id').val();
        var url = id ? BASE_URL + '/update/' + id : BASE_URL + '/store';
 
        // Clear previous errors
        $('#title').removeClass('is-invalid');
        $('#description').removeClass('is-invalid');
        $('#title_error').text('');
        $('#description_error').text('');
        $('#image_error').text('');
 
        var formData = new FormData();
        formData.append('title', $('#title').val().trim());
        formData.append('description', $('#description').val().trim());
 
        // ✅ Append image only if a new file selected
        if ($('#image')[0].files.length > 0) {
            formData.append('image', $('#image')[0].files[0]);
        }
 
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function (res) {
                if (res.status === 'error') {
                    showErrors(res.errors);
                } else {
                    $('#blogModal').modal('hide');
                    table.ajax.reload();
                    toastMsg(res.message, 'success');
                }
            },
            error: function (xhr) {
                console.log(xhr.responseText);
            }
        });
    }
 
    // ✅ Delete confirm
    function confirmDelete(id) {
        deleteId = id;
        $('#deleteModal').modal('show');
    }
 
    $('#confirmDeleteBtn').on('click', function () {
        $.get(BASE_URL + '/delete/' + deleteId, function (res) {
            $('#deleteModal').modal('hide');
            table.ajax.reload();
            toastMsg(res.message, 'danger');
            deleteId = null;
        });
    });
 
    // ✅ Toast notification
    function toastMsg(msg, type) {
        var toast = $(`
            <div class="toast align-items-center text-white bg-${type} border-0 position-fixed bottom-0 end-0 m-3"
                role="alert" style="z-index:9999">
                <div class="d-flex">
                    <div class="toast-body">${msg}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
                </div>
            </div>
        `);
        $('body').append(toast);
        var bsToast = new bootstrap.Toast(toast[0], { delay: 3000 });
        bsToast.show();
        toast[0].addEventListener('hidden.bs.toast', function () { toast.remove(); });
    }
</script>
 
</body>
</html>