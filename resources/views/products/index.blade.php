@extends('templates.layout')

@push('style')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/css/tabulator_bootstrap5.min.css"
          crossorigin="anonymous" />
@endpush

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Products</h1>
                </div>
                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Products</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createProductModal">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                PRODUCT
                            </button>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif
                            <div class="d-flex gap-2 mb-3">
                                <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-csv me-1" aria-hidden="true"></i>
                                    Export CSV
                                </button>
                                <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-filetype-json me-1" aria-hidden="true"></i>
                                    Export JSON
                                </button>
                                <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-printer me-1" aria-hidden="true"></i>
                                    Print
                                </button>
                            </div>
                            <div id="product-table" aria-label="Products"></div>
                            <div id="table-pagination" class="d-flex flex-wrap gap-2 justify-content-end mt-2"></div>
                        </div>
                        <div class="card-footer">The footer of the card</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('modal')
    @include('products.modal')
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
            crossorigin="anonymous"></script>
    <script>
        window.deleteProduct = function (id) {
            if (!confirm('Hapus product ini?')) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = "{{ url('products') }}/" + id;

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = "{{ csrf_token() }}";
            form.appendChild(csrfInput);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = 'DELETE';
            form.appendChild(methodInput);

            document.body.appendChild(form);
            form.submit();
        };

        document.addEventListener('DOMContentLoaded', () => {
            const table = new Tabulator('#product-table', {
                ajaxURL: @json(route('products.api', ['q' => $search ?: null])),
                layout: 'fitColumns',
                filterMode: 'local',
                pagination: 'local',
                paginationElement: document.getElementById('table-pagination'),
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50, 100],
                movableColumns: true,
                columns: [
                    {
                        title: 'ID',
                        field: 'id',
                        width: 80,
                        headerSort: true,
                    },
                    {
                        title: 'Product Name',
                        field: 'name',
                    },
                    {
                        title: 'Price',
                        field: 'price',
                    },
                    {
                        title: 'Stock',
                        field: 'stock',
                        width: 120,
                    },
                    {
                        title: 'Aksi',
                        field: 'id',
                        formatter: function (cell) {
                            const id = cell.getValue();
                            const editUrl = "{{ url('products') }}/" + id + "/edit";

                            return `<a href="${editUrl}" class="btn btn-success">Edit</a>
                                <button onclick="deleteProduct(${id})" class="btn btn-danger">Hapus</button>`;
                        },
                        headerSort: false,
                        width: 200,
                        hozAlign: 'center',
                    },
                ],
            });

            table.on('renderComplete', () => {
                document.querySelectorAll('#table-pagination button').forEach((button) => {
                    button.classList.add('btn', 'btn-sm', 'btn-outline-secondary');
                });
            });

            document.getElementById('export-csv').addEventListener('click', () => {
                table.download('csv', 'products.csv');
            });
            document.getElementById('export-json').addEventListener('click', () => {
                table.download('json', 'products.json');
            });
            document.getElementById('print-table').addEventListener('click', () => {
                table.print(false, true);
            });

            @if ($errors->any())
                bootstrap.Modal.getOrCreateInstance(document.getElementById('createProductModal')).show();
            @endif
        });
    </script>
@endpush
