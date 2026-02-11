<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/session.php';
startSecureSession();
if (empty($_SESSION['admin_id'])) {
    header('Location: /admin/login.php');
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>eCommerce Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Admin Dashboard</h1>
        <button id="refreshBtn" class="btn btn-sm btn-primary">Refresh</button>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">Orders Workflow</div>
                <div class="card-body">
                    <table class="table table-sm" id="ordersTable">
                        <thead><tr><th>#</th><th>Order</th><th>Customer</th><th>Total</th><th>Status</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header">Traffic (Daily)</div>
                <ul class="list-group list-group-flush" id="trafficList"></ul>
            </div>
            <div class="card">
                <div class="card-header">Bulk Product Upload (.xlsx)</div>
                <div class="card-body">
                    <form id="bulkForm" enctype="multipart/form-data">
                        <input class="form-control mb-2" type="file" name="sheet" accept=".xlsx" required>
                        <button class="btn btn-success w-100" type="submit">Upload</button>
                    </form>
                    <small id="bulkMessage" class="text-muted"></small>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
const statusMap = {0:'Pending',1:'Processing',2:'Shipped',3:'Delivered'};

function loadOrders() {
  $.getJSON('/api/orders.php', function(res) {
    const rows = (res.data || []).map(o => `
      <tr>
        <td>${o.id}</td>
        <td>${o.order_number}</td>
        <td>${o.customer_name}</td>
        <td>$${o.total_amount}</td>
        <td>
          <select class="form-select form-select-sm status-select" data-id="${o.id}">
            ${Object.entries(statusMap).map(([v,t]) => `<option value="${v}" ${parseInt(o.status)===parseInt(v)?'selected':''}>${t}</option>`).join('')}
          </select>
        </td>
      </tr>
    `).join('');
    $('#ordersTable tbody').html(rows);
  });
}

function loadTraffic() {
  $.getJSON('/api/traffic_reports.php', function(res) {
    const rows = (res.daily || []).map(d => `<li class="list-group-item d-flex justify-content-between"><span>${d.label}</span><strong>${d.hits}</strong></li>`).join('');
    $('#trafficList').html(rows || '<li class="list-group-item">No data</li>');
  });
}

$(document).on('change', '.status-select', function() {
  $.ajax({
    url:'/api/orders.php',
    method:'PATCH',
    contentType:'application/json',
    data:JSON.stringify({id:$(this).data('id'), status:parseInt($(this).val(), 10)}),
  });
});

$('#bulkForm').on('submit', function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  $.ajax({
    url:'/api/bulk_upload.php',
    method:'POST',
    data:formData,
    processData:false,
    contentType:false,
    success:function(res){ $('#bulkMessage').text(`Imported: ${res.imported}`); },
    error:function(xhr){ $('#bulkMessage').text(xhr.responseJSON?.message || 'Upload failed'); }
  });
});

$('#refreshBtn').on('click', function(){ loadOrders(); loadTraffic(); });
loadOrders(); loadTraffic();
</script>
</body>
</html>
