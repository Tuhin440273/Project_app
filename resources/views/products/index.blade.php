@extends('layouts.app')

@section('content')
<h3 class="mb-4">Product List (API)</h3>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Code</th>
            <th>Category</th>
            <th>Price</th>
        </tr>
    </thead>
    <tbody id="productTable">
        <tr>
            <td colspan="5" class="text-center">Loading...</td>
        </tr>
    </tbody>
</table>

<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("/api/products")
        .then(response => response.json())
        .then(data => {
            let rows = '';

            if (!data || data.length === 0) {
                rows = `<tr>
                    <td colspan="5" class="text-center text-danger">
                        No data found
                    </td>
                </tr>`;
            } else {
                data.forEach(p => {
                    rows += `
                        <tr>
                            <td>${p.id}</td>
                            <td>${p.name}</td>
                            <td>${p.code}</td>
                            <td>${p.category}</td>
                            <td>${p.price ?? ''}</td>
                        </tr>
                    `;
                });
            }

            document.getElementById("productTable").innerHTML = rows;
        })
        .catch(error => {
            document.getElementById("productTable").innerHTML =
                `<tr><td colspan="5" class="text-danger text-center">API Error</td></tr>`;
            console.error(error);
        });
});
</script>
@endsection
