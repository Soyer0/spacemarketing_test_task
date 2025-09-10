<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lead Statuses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Lead Manager</a>
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Add Lead</a>
            <a class="nav-link active" href="statuses.php">Statuses</a>
        </div>
    </div>
</nav>

<div class="container">
    <div class="card shadow-sm">
        <div class="card-header">
            <h4 class="mb-0">Lead Statuses</h4>
        </div>
        <div class="card-body">
            <form id="filterForm" class="row g-3 mb-3">
                <div class="col-md-5">
                    <label class="form-label">Date From</label>
                    <input type="datetime-local" name="date_from" class="form-control">
                </div>
                <div class="col-md-5">
                    <label class="form-label">Date To</label>
                    <input type="datetime-local" name="date_to" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>FTD</th>
                    </tr>
                    </thead>
                    <tbody id="statusTable"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    async function loadStatuses(params = {}){
        let res = await fetch("api.php?action=getstatuses", {
            method: "POST",
            headers: {"Content-Type": "application/json"},
            body: JSON.stringify(params)
        });
        let text = await res.text();
        let json;
        try {
            json = JSON.parse(text);
        } catch(e) {
            json = {status: false, error: "Invalid JSON", raw: text};
        }

        let tbody = document.getElementById("statusTable");
        tbody.innerHTML = "";
        if (json.data) {
            json.data.forEach(row => {
                let tr = document.createElement("tr");
                tr.innerHTML = `
                <td>${row.id}</td>
                <td>${row.email}</td>
                <td>${row.status}</td>
                <td>${row.ftd}</td>`;
                tbody.appendChild(tr);
            });
        } else {
            tbody.innerHTML = `<tr><td colspan="4" class="text-danger">${json.error || "No data"}</td></tr>`;
        }
    }

    document.getElementById("filterForm").addEventListener("submit", function(e){
        e.preventDefault();
        const formData = new FormData(this);
        const params = Object.fromEntries(formData);
        loadStatuses(params);
    });

    loadStatuses();
</script>

</body>
</html>
