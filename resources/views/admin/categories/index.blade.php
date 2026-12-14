@extends('admin.layouts.master')
@section('title','Categories')
@section('page-title','Categories')
@section('content')
    <div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
        <h5 class="mb-1">Categories</h5>
        <small class="text-muted">Manage product categories for your storefront.</small>
        </div>
        @can('categories.create')
        <button type="button" class="btn btn-primary" id="btnAddCategory">
            <i class="ti ti-plus me-1"></i>Add Category
        </button>
        @endcan
    </div>
    <div class="card-datatable table-responsive">
        <table id="cats-table" class="table align-middle w-100">
        <thead class="table-light">
            <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Slug</th>
            <th>Featured</th>
            <th>Status</th>
            <th>Sort</th>
            <th width="100">Actions</th>
            </tr>
        </thead>
        </table>
    </div>
    </div>

    <!-- Category Modal -->
    <div class="modal fade" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
        <div class="modal-header">
            <div>
                <h5 class="modal-title mb-0" id="categoryModalTitle">Add Category</h5>
                <small class="text-muted" id="categoryModalSub">Create a new product category.</small>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="js-ajax-form" id="categoryForm" data-reload-table="1">
            @csrf
            <input type="hidden" name="_method" id="categoryFormMethod" value="POST">
            <div class="modal-body">
            <div class="alert alert-danger js-form-errors d-none"></div>
            <div class="row g-3">
                <div class="col-md-6">
                <label class="form-label">Name <span class="text-danger">*</span></label>
                <input name="name" id="cat_name" class="form-control" placeholder="Category name" required>
                </div>
                <div class="col-md-6">
                <label class="form-label">Slug</label>
                <input name="slug" id="cat_slug" class="form-control" placeholder="auto-from-name">
                <small class="text-muted">Leave empty to auto-generate.</small>
                </div>
                <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" id="cat_description" class="form-control" rows="3" placeholder="Short description (optional)"></textarea>
                </div>
                <div class="col-md-6">
                <label class="form-label">Category Image</label>
                <input type="file" name="image" id="cat_image" class="form-control" accept="image/*">
                <small class="text-muted">JPG/PNG/WEBP. Keep under server upload limit.</small>
                <div class="mt-2" id="catImagePreviewWrap" style="display:none;">
                    <img id="catImagePreview" src="" alt="Preview" style="height:90px;max-width:100%;object-fit:cover;border-radius:8px;border:1px solid #e9ecef;">
                </div>
                </div>
                <div class="col-md-3">
                <label class="form-label">Sort Order</label>
                <input type="number" name="sort_order" id="cat_sort_order" class="form-control" value="0" min="0">
                </div>
                <div class="col-md-3">
                <label class="form-label d-block">Status</label>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cat_is_active" checked>
                    <label class="form-check-label" for="cat_is_active">Active</label>
                </div>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="cat_is_featured">
                    <label class="form-check-label" for="cat_is_featured">Featured</label>
                </div>
                </div>
                <div class="col-md-6">
                <label class="form-label">SEO Title</label>
                <input name="seo_title" id="cat_seo_title" class="form-control" placeholder="SEO title (optional)">
                </div>
                <div class="col-md-6">
                <label class="form-label">SEO Description</label>
                <input name="seo_description" id="cat_seo_description" class="form-control" placeholder="SEO description (optional)">
                </div>
            </div>
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy me-1"></i><span id="categorySubmitText">Save Category</span>
            </button>
            </div>
        </form>
        </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(function () {
            const table = $('#cats-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('admin.categories.index') }}',
                order: [[0, 'desc']],
                columns: [
                    { data: 'id', name: 'id', width: '60' },
                    { data: 'image_preview', name: 'image', orderable: false, searchable: false, width: '80' },
                    { data: 'name', name: 'name' },
                    { data: 'slug', name: 'slug' },
                    { data: 'is_featured', name: 'is_featured', orderable: false, searchable: false },
                    { data: 'is_active', name: 'is_active', orderable: false, searchable: false },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
                ]
            });

            const modalEl = document.getElementById('categoryModal');
            const modal = new bootstrap.Modal(modalEl);
            const form = document.getElementById('categoryForm');
            const storeUrl = @json(route('admin.categories.store'));

            function resetCategoryForm() {
                form.reset();
                form.action = storeUrl;
                document.getElementById('categoryFormMethod').value = 'POST';
                document.getElementById('categoryModalTitle').textContent = 'Add Category';
                document.getElementById('categoryModalSub').textContent = 'Create a new product category.';
                document.getElementById('categorySubmitText').textContent = 'Save Category';
                document.getElementById('cat_is_active').checked = true;
                document.getElementById('cat_is_featured').checked = false;
                document.getElementById('cat_sort_order').value = 0;
                document.getElementById('catImagePreviewWrap').style.display = 'none';
                document.getElementById('catImagePreview').src = '';
                window.AdminAjax && window.AdminAjax.clearErrors(form);
            }

            function setPreview(url) {
                const wrap = document.getElementById('catImagePreviewWrap');
                const img = document.getElementById('catImagePreview');
                if (url) { img.src = url; wrap.style.display = ''; }
                else { img.src = ''; wrap.style.display = 'none'; }
            }

            document.getElementById('btnAddCategory')?.addEventListener('click', function () {
                resetCategoryForm();
                modal.show();
            });

            document.getElementById('cat_image').addEventListener('change', function (e) {
                const file = e.target.files && e.target.files[0];
                setPreview(file ? URL.createObjectURL(file) : '');
            });

            $(document).on('click', '.js-edit-category', async function () {
                const url = this.dataset.url;
                try {
                const data = await window.AdminAjax.request(url, { method: 'GET' });
                const c = data.category;
                resetCategoryForm();
                form.action = data.update_url;
                document.getElementById('categoryFormMethod').value = 'PUT';
                document.getElementById('categoryModalTitle').textContent = 'Edit Category';
                document.getElementById('categoryModalSub').textContent = 'Update category details.';
                document.getElementById('categorySubmitText').textContent = 'Update Category';

                document.getElementById('cat_name').value = c.name || '';
                document.getElementById('cat_slug').value = c.slug || '';
                document.getElementById('cat_description').value = c.description || '';
                document.getElementById('cat_sort_order').value = c.sort_order ?? 0;
                document.getElementById('cat_seo_title').value = c.seo_title || '';
                document.getElementById('cat_seo_description').value = c.seo_description || '';
                document.getElementById('cat_is_active').checked = !!c.is_active;
                document.getElementById('cat_is_featured').checked = !!c.is_featured;
                setPreview(c.image || '');
                modal.show();
                } catch (err) {
                window.AdminAjax.notify('error', err?.data?.message || err.message || 'Failed to load category.');
                }
            });

            form.addEventListener('ajax:success', function () {
                modal.hide();
                table.ajax.reload(null, false);
                resetCategoryForm();
            });

                modalEl.addEventListener('hidden.bs.modal', function () {
                    resetCategoryForm();
                });
            });
    </script>
@endpush
