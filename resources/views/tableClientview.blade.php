
<div class="row">
    <div class="col-md-12">
        <div class="card mb-0">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title position-relative">Recent Quotes <br> <span
                            class="position-absolute top-0 end-0 "> <button
                                class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                id="add-accounts" data-bs-toggle="modal"
                                data-bs-target="#addInvoices">Create Quotes</button></span>
                    </h5>
                    
                    <div class="table-responsive">
                        <div class="col buttonsprint">
                        </div>
                        <table
                            class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                            <thead>
                                <th><label class="container-checkbox">
                                        <input type="checkbox" name="category_all"
                                            class="select_all">
                                        <span class="checkmark"></span>
                                    </label>
                                </th>
                                <th>Invoice ID</th>
                                <th>Invoice Date</th>
                                <th>Description</th>
                                <th>Invoice Amount</th>
                                <th>GST Status</th>
                                <th>Outstanding Amount</th>
                            </thead>
                            <tbody>
                                @foreach ($invoiceClient as $row)
                                    <tr>
                                        <td class="text-start checkbox">
                                            <label class="container-checkbox">
                                                <input type="checkbox">
                                                <span class="checkmark"></span>
                                            </label>
                                        </td>
                                        <td> {{ $row['id'] }} </td>
                                        <td>{{ $row['invoiceDate'] }}</td>
                                        <td>{{ $row['description'] }} </td>
                                        <td>{{ $row['Amount'] }} </td>
                                        <td>{{ $row['GST'] }} </td>
                                        <td>{{ $row['finalTotal'] }} </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="col-md-4 status-change-bottom-bar">
                    <div class="input-group mb-3">
                        <div class="input-group-append">
                            <div class="input-group-append">
                                <button class="btn btn-secondary form-control"></iconify-icon>
                                    Convert To
                                </button>
                            </div>
                        </div>
                        <select class="custom-select form-control" id="inputGroupSelect02">
                            <option selected>Active</option>
                            <option value="1">Void</option>
                        </select>
                        <div class="input-group-append">
                            <div class="input-group-append">
                                <button
                                    class="btn btn- btn-success btn-outline-success form-control"
                                    style="color: antiquewhite" type="button">Apply
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>