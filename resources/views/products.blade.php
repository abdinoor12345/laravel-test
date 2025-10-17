<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Product Manager</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="p-4">
<div id="alertBox"></div>

<div class="container">
    <h2 class="mb-4 text-center">Product Manager (Laravel + AJAX)</h2>

    <div class="card mb-4">
        <div class="card-header">Add / Edit Product</div>
        <div class="card-body">
            <form id="productForm">
                <input type="hidden" id="product_id">

                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" id="product_name" name="product_name" class="form-control" placeholder="Product Name" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" id="quantity" name="quantity" class="form-control" placeholder="Quantity" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" id="price" name="price" class="form-control" placeholder="Price" step="0.01" required>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">All Products</div>
        <div class="card-body">
            <table class="table table-bordered text-center" id="productTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Total Value</th>
                        <th>Date Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>{{ $item->price }}</td>
                            <td>{{ $item->total_value }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning editBtn"
                                    data-id="{{ $item->id }}"
                                    data-name="{{ $item->product_name }}"
                                    data-qty="{{ $item->quantity }}"
                                    data-price="{{ $item->price }}">
                                    Edit
                                </button>
                            </td>
                            <td>
    <button class="btn btn-sm btn-warning editBtn"
        data-id="{{ $item->id }}"
        data-name="{{ $item->product_name }}"
        data-qty="{{ $item->quantity }}"
        data-price="{{ $item->price }}">
        Edit
    </button>
    <button class="btn btn-sm btn-danger deleteBtn" data-id="{{ $item->id }}">
        Delete
    </button>
</td>

                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="fw-bold">
                        <td colspan="4">Sum Total</td>
                        <td colspan="3" id="sumTotal">
                            {{ $items->sum('total_value') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
 <script>
 function showAlert(message, type = 'success') {
    let alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show mt-3" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    $('#alertBox').html(alertHtml);

     setTimeout(() => {
        $('.alert').alert('close');
    }, 3000);
}

 $.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

 $('#productForm').on('submit', function(e) {
    e.preventDefault();

    let id = $('#product_id').val();
    let url = id ? '/products/' + id : '/products';
    let method = id ? 'PUT' : 'POST';

    $.ajax({
        url: url,
        type: method,
        data: {
            product_name: $('#product_name').val(),
            quantity: $('#quantity').val(),
            price: $('#price').val(),
        },
        success: function(response) {
            if (response.success) {
                updateTable(response.items);
                $('#productForm')[0].reset();
                $('#product_id').val('');
                showAlert(response.message || (id ? 'Product updated successfully!' : 'Product added successfully!'));
            }
        },
        error: function(xhr) {
            showAlert('Something went wrong. Please check your inputs.', 'danger');
        }
    });
});

 $(document).on('click', '.editBtn', function() {
    $('#product_id').val($(this).data('id'));
    $('#product_name').val($(this).data('name'));
    $('#quantity').val($(this).data('qty'));
    $('#price').val($(this).data('price'));
    showAlert('Editing mode enabled. Update and submit the form.', 'info');
});

 $(document).on('click', '.deleteBtn', function() {
    if (!confirm('Are you sure you want to delete this product?')) return;

    let id = $(this).data('id');

    $.ajax({
        url: '/products/' + id,
        type: 'POST', 
        data: { _method: 'DELETE' },
        success: function(response) {
            if (response.success) {
                updateTable(response.items);
                showAlert(response.message || 'Product deleted successfully!');
            }
        },
        error: function(xhr) {
            showAlert('Failed to delete product.', 'danger');
        }
    });
});

 function updateTable(items) {
    let tbody = '';
    let total = 0;

    $.each(items, function(index, item) {
        tbody += `
            <tr>
                <td>${item.product_name}</td>
                <td>${item.quantity}</td>
                <td>${item.price}</td>
                <td>${item.created_at}</td>
                <td>${item.total_value}</td>
                <td>
                    <button class="btn btn-sm btn-warning editBtn"
                        data-id="${item.id}"
                        data-name="${item.product_name}"
                        data-qty="${item.quantity}"
                        data-price="${item.price}">
                        Edit
                    </button>
                    <button class="btn btn-sm btn-danger deleteBtn"
                        data-id="${item.id}">
                        Delete
                    </button>
                </td>
            </tr>
        `;
        total += parseFloat(item.total_value);
    });

    $('#productTable tbody').html(tbody);
    $('#sumTotal').text(total.toFixed(2));
}
</script>


</body>
</html>
