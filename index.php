<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Lead</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Lead Manager</a>
        <div class="navbar-nav">
            <a class="nav-link active" href="index.php">Add Lead</a>
            <a class="nav-link" href="statuses.php">Statuses</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Add New Lead</h4>
        </div>
        <div class="card-body">
            <form id="leadForm" class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="firstName" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="lastName" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary" type="submit">Submit Lead</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-4">
        <h5>Response</h5>
        <pre id="response" class="bg-dark text-white p-3 rounded"></pre>
    </div>
</div>

<script>
    document.getElementById("leadForm").addEventListener("submit", async function(e){
        e.preventDefault();
        const formData = new FormData(this);
        const data = Object.fromEntries(formData);

        let res = await fetch("api.php?action=addlead", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(data)
        });
        let text = await res.text();
        let json;
        try {
            json = JSON.parse(text);
        } catch(e) {
            json = {status: false, error: "Invalid JSON", raw: text};
        }
        document.getElementById("response").textContent = JSON.stringify(json, null, 2);
    });
</script>

</body>
</html>
