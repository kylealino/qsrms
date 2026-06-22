<?php
$this->request = \Config\Services::request();
$this->db = \Config\Database::connect();

// ==============================
// FETCH ALL PRODUCTS
// ==============================
$query = $this->db->query("
    SELECT 
        product_id,
        product_name,
        category,
        purchase_price,
        selling_price,
        stock_qty,
        reorder_level,
        status,
        created_at,
        updated_at
    FROM tbl_products 
    ORDER BY product_name ASC
");
$products = $query->getResultArray();

$total_products = count($products);
$total_stock = $this->db->query("SELECT COALESCE(SUM(stock_qty),0) as total FROM tbl_products")->getRow()->total;
$total_value = $this->db->query("SELECT COALESCE(SUM(purchase_price * stock_qty),0) as total FROM tbl_products")->getRow()->total;

echo view('templates/myheader.php');
?>
<style>
    :root {
        --primary: #1e3a5f;
        --primary-dark: #0f2b44;
        --danger: #dc2626;
        --danger-dark: #b91c1c;
        --success: #10b981;
        --warning: #f59e0b;
        --info: #3b82f6;
        --gray-50: #f8fafc;
        --gray-100: #f1f5f9;
        --gray-200: #e2e8f0;
        --gray-300: #cbd5e1;
        --gray-400: #94a3b8;
        --gray-500: #64748b;
        --gray-600: #475569;
        --gray-700: #334155;
        --gray-800: #1e293b;
    }

    body {
        background: var(--gray-50);
    }

    .attendance-card {
        border-radius: 20px;
        border: 1px solid var(--gray-200);
        transition: all 0.3s ease;
        background: #ffffff;
        margin-bottom: 20px;
    }

    .attendance-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 20px -12px rgba(0,0,0,0.1);
        border-color: var(--gray-300);
    }

    .attendance-card .card-body {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px;
    }

    .attendance-value {
        font-size: 32px;
        font-weight: 700;
        line-height: 1.2;
        color: var(--gray-800);
    }

    .attendance-icon {
        font-size: 42px;
        opacity: 0.12;
        color: var(--primary);
    }

    .attendance-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--gray-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .attendance-sub {
        font-size: 11px;
        color: var(--gray-400);
        margin-top: 6px;
    }

    .card {
        border-radius: 20px;
        border: 1px solid var(--gray-200);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        background: #ffffff;
        margin-bottom: 24px;
    }

    .card-header {
        background: #ffffff;
        border-bottom: 1px solid var(--gray-200);
        padding: 16px 24px;
    }

    .card-body {
        padding: 20px 24px;
    }

    .form-label {
        font-size: 12px;
        font-weight: 600;
        color: var(--gray-600);
        margin-bottom: 6px;
        display: block;
    }

    .form-control, select.form-control {
        border: 1.5px solid var(--gray-200);
        border-radius: 12px;
        padding: 10px 14px;
        font-size: 13px;
        color: var(--gray-700);
        background: #ffffff;
        transition: all 0.2s;
        width: 100%;
    }

    .form-control:focus, select.form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(30,58,95,0.08);
    }

    .btn-danger {
        background: var(--danger);
        border: none;
        border-radius: 12px;
        padding: 10px 20px;
        font-size: 13px;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-danger:hover {
        background: var(--danger-dark);
        transform: translateY(-1px);
    }

    .btn-warning {
        background: var(--warning);
        border: none;
        border-radius: 12px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        transition: all 0.2s;
        color: #ffffff;
    }

    .btn-warning:hover {
        opacity: 0.85;
        transform: translateY(-1px);
        color: #ffffff;
    }

    .badge {
        font-size: 10px;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 30px;
        letter-spacing: 0.3px;
    }

    .bg-success {
        background: var(--success) !important;
    }

    .bg-danger {
        background: var(--danger) !important;
    }

    .bg-warning {
        background: var(--warning) !important;
        color: #ffffff;
    }

    .bg-primary {
        background: var(--primary) !important;
    }

    .bg-secondary {
        background: var(--gray-400) !important;
    }

    .breadcrumb {
        background: transparent;
        padding: 0;
        margin-bottom: 1rem;
    }

    .breadcrumb-item a {
        text-decoration: none;
        color: var(--gray-500);
        font-size: 12px;
    }

    .breadcrumb-item.active {
        color: var(--primary);
        font-weight: 600;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table thead th {
        font-size: 12px;
        font-weight: 600;
        color: var(--gray-500);
        background: var(--gray-50);
        border-bottom: 1px solid var(--gray-200);
        padding: 14px 12px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        text-align: center;
    }

    .table tbody td {
        font-size: 13px;
        color: var(--gray-700);
        padding: 12px;
        border-bottom: 1px solid var(--gray-100);
        vertical-align: middle;
        text-align: center;
    }

    .table-hover tbody tr:hover {
        background: var(--gray-50);
    }

    .dataTables_wrapper {
        font-family: 'Inter', sans-serif;
        overflow-x: visible !important;
    }

    .dataTables_filter {
        float: right;
        margin-bottom: 20px;
    }

    .dataTables_filter label {
        font-size: 12px;
        font-weight: 500;
        color: var(--gray-500);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .dataTables_filter input {
        width: 220px;
        padding: 8px 14px;
        border: 1.5px solid var(--gray-200);
        border-radius: 12px;
        font-size: 12px;
        transition: all 0.2s;
    }

    .dataTables_filter input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(30,58,95,0.08);
    }

    .dataTables_paginate {
        float: right;
        margin-top: 20px;
    }

    .dataTables_paginate .paginate_button {
        padding: 6px 12px !important;
        margin: 0 3px !important;
        border-radius: 10px !important;
        border: 1px solid var(--gray-200) !important;
        background: #ffffff !important;
        color: var(--gray-600) !important;
        font-size: 11px !important;
        font-weight: 600 !important;
        transition: all 0.2s;
    }

    .dataTables_paginate .paginate_button.current {
        background: var(--danger) !important;
        border-color: var(--danger) !important;
        color: #ffffff !important;
    }

    .dataTables_paginate .paginate_button:hover {
        background: var(--gray-50) !important;
        border-color: var(--gray-300) !important;
        color: var(--primary) !important;
    }

    .dataTables_info {
        float: left;
        font-size: 12px;
        color: var(--gray-500);
        margin-top: 20px;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 20px;
        border: 1px solid var(--gray-200);
    }

    .modal-header {
        border-bottom: 1px solid var(--gray-200);
        padding: 16px 24px;
    }

    .modal-footer {
        border-top: 1px solid var(--gray-200);
        padding: 16px 24px;
    }

    .modal-title {
        font-weight: 600;
        color: var(--gray-800);
    }

    .btn-close:focus {
        box-shadow: none;
    }

    @media (max-width: 768px) {
        .dataTables_filter,
        .dataTables_paginate,
        .dataTables_info {
            float: none;
            text-align: center;
        }
        
        .dataTables_filter {
            margin-bottom: 15px;
        }
        
        .dataTables_filter label {
            justify-content: center;
        }
        
        .dataTables_paginate {
            margin-top: 15px;
        }
        
        .dataTables_info {
            margin-top: 15px;
            margin-bottom: 10px;
        }
        
        .attendance-value {
            font-size: 24px;
        }
        
        .attendance-icon {
            font-size: 34px;
        }
    }
</style>

<div class="me-products-msg"></div>
<input type="hidden" id="__siteurl" data-mesiteurl="<?=site_url();?>" />

<div class="row mb-2">
    <div class="col-12">
        <h4 class="fw-semibold my-3">Product Management</h4>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="<?=site_url();?>mydashboard">
                        <i class="ti ti-home"></i>
                    </a>
                </li>
                <li class="breadcrumb-item">Inventory</li>
                <li class="breadcrumb-item active">Products</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Dashboard Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card attendance-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="attendance-label">Total Products</div>
                    <div class="attendance-value"><?=$total_products;?></div>
                    <div class="attendance-sub">Active products</div>
                </div>
                <i class="ti ti-box attendance-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card attendance-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="attendance-label">Total Stock</div>
                    <div class="attendance-value"><?=$total_stock;?></div>
                    <div class="attendance-sub">Units in inventory</div>
                </div>
                <i class="ti ti-package attendance-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card attendance-card h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="attendance-label">Total Value</div>
                    <div class="attendance-value">₱<?=number_format($total_value,0);?></div>
                    <div class="attendance-sub">Inventory value</div>
                </div>
                <i class="ti ti-currency-peso attendance-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Products Table -->
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h6 class="fw-semibold mb-0">All Products</h6>
                <span class="badge bg-light text-dark border"><?=$total_products;?> records</span>
            </div>

            <div class="card-body">
                <table id="productsTable" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Category</th>
                            <th>Purchase Price</th>
                            <th>Selling Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach($products as $row): ?>
                        <tr>
                            <td><strong><?=$row['product_name'];?></strong></td>
                            <td>
                                <span class="badge bg-primary"><?=$row['category'];?></span>
                            </td>
                            <td>₱<?=number_format($row['purchase_price'],2);?></td>
                            <td>₱<?=number_format($row['selling_price'],2);?></td>
                            <td>
                                <?php if($row['stock_qty'] <= $row['reorder_level']): ?>
                                    <span class="badge bg-danger"><?=$row['stock_qty'];?></span>
                                <?php else: ?>
                                    <span class="badge bg-success"><?=$row['stock_qty'];?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['status'] == 'ACTIVE'): ?>
                                    <span class="badge bg-success">ACTIVE</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">INACTIVE</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <button class="btn btn-warning btn-sm edit-product-btn" 
                                        data-id="<?=$row['product_id'];?>"
                                        data-name="<?=$row['product_name'];?>"
                                        data-category="<?=$row['category'];?>"
                                        data-purchase="<?=$row['purchase_price'];?>"
                                        data-selling="<?=$row['selling_price'];?>"
                                        data-stock="<?=$row['stock_qty'];?>"
                                        data-status="<?=$row['status'];?>">
                                    <i class="ti ti-edit"></i> Edit
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Product Modal -->
<div class="modal fade" id="editProductModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form class="product-update-form" id="productUpdateForm">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="ti ti-edit me-2"></i>Edit Product
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" id="edit_product_id" name="product_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Product Name</label>
                        <input type="text" id="edit_product_name" class="form-control" name="product_name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category" id="edit_category" class="form-control" required>
                            <option value="">Select</option>
                            <option value="Merchandise">Merchandise</option>
                            <option value="Accessories">Accessories</option>
                            <option value="Beverages">Beverages</option>
                            <option value="Food">Food</option>
                            <option value="Supplements">Supplements</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Purchase Price</label>
                            <input type="number" step="0.01" id="edit_purchase_price" class="form-control" name="purchase_price" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Selling Price</label>
                            <input type="number" step="0.01" id="edit_selling_price" class="form-control" name="selling_price" required>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-device-floppy me-1"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?=base_url('assets/js/products/products.js?v=1');?>"></script>

<script>
$(document).ready(function () {

    $('#productsTable').DataTable({
        pageLength: 15,
        lengthChange: false,
        order: [[0, 'asc']],
        language: {
            search: "Search Products:"
        }
    });

    // Populate modal with product data
    $(document).on('click', '.edit-product-btn', function() {
        var product_id = $(this).data('id');
        var product_name = $(this).data('name');
        var category = $(this).data('category');
        var purchase_price = $(this).data('purchase');
        var selling_price = $(this).data('selling');
        
        $('#edit_product_id').val(product_id);
        $('#edit_product_name').val(product_name);
        $('#edit_category').val(category);
        $('#edit_purchase_price').val(purchase_price);
        $('#edit_selling_price').val(selling_price);
        
        $('#editProductModal').modal('show');
    });

});
</script>

<?php
echo view('templates/myfooter.php');
?>