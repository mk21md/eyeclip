<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h1 class="h5 mb-3">Admin Login</h1>
                    <form id="loginForm">
                        <input type="email" class="form-control mb-2" name="email" placeholder="Email" required>
                        <input type="password" class="form-control mb-2" name="password" placeholder="Password" required>
                        <button class="btn btn-primary w-100" type="submit">Login</button>
                        <small id="message" class="text-danger"></small>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#loginForm').on('submit', function(e){
  e.preventDefault();
  const payload = {email:this.email.value, password:this.password.value};
  $.ajax({
    url:'/api/auth.php',
    method:'POST',
    contentType:'application/json',
    data:JSON.stringify(payload),
    success:() => location.href='/admin/dashboard.php',
    error:(xhr) => $('#message').text(xhr.responseJSON?.message || 'Login failed')
  });
});
</script>
</body>
</html>
