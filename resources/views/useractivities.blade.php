@extends('layouts.main')
@section('mainContainer')

<div class="page-wrapper">

    <div class="content container-fluid">
        <div class="crms-title row bg-white">
            <div class="col ">
                <h3 class="page-title m-0">
                    <span class="page-title-icon bg-gradient-primary text-white me-2">
                        <i class='bx bxs-user' ></i>
                    </span> Users Activities
                </h3>
            </div>
            <div class="col text-end">
                <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                    <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
                    <li class="breadcrumb-item active">Users Activites</li>
                </ul>
            </div>
            
        </div>
        <div class="crms-title row bg-white" >
            <div class="col ">
                <h3 class="page-title m-0">
                    Filter Options
                </h3>
            </div>
            <div class="form-group row">
                <div class="col-lg">
                    <label class="col-form-label"> Branch </label>
                    <select class="form-control">
                        <option>head office</option>
                      
                        <option>nepal office</option>
                     
                    </select>
                </div>
                <div class="col-lg">
                    <label class="col-form-label"> User<span
                            class="text-danger"></span></label>
                            <select class="form-control">
                                <option>us1</option>
                                <option>Fe2</option>
                                <option>us3</option>
                             
                            </select>
                </div>
                <div class="col-lg">
                    <label class="col-form-label"> Start Date<span
                            class="text-danger"></span></label>
                    <input class="form-control" type="date" name="task-name" id="task-name"
                        placeholder="Date">
                </div>
                <div class="col-lg">
                    <label class="col-form-label"> End Date<span
                            class="text-danger"></span></label>
                    <input class="form-control" type="date" name="task-name" id="task-name"
                        placeholder="Date">
                </div>
               
            </div>
        </div>

        <div class="page-header pt-3 mb-0 ">
            <div class="row">
                <div class="col pb-2">
                    <button class="btn btn-primary font-weight-bold text-white" style="font-size: 14px;">Copy</button>
                    <button class="btn btn-primary font-weight-bold text-white" style="font-size: 14px;">CSV</button>
                    <button class="btn btn-primary font-weight-bold text-white" style="font-size: 14px;">Excel</button>
                    <button class="btn btn-primary font-weight-bold text-white" style="font-size: 14px;">Pdf</button>
                    <button class="btn btn-primary font-weight-bold text-white" style="font-size: 14px;">Print</button>
                </div>
                
                
            </div>
        </div>


        <div class="row">
            <div class="col-md-12">
                <div class="card mb-0">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-nowrap custom-table mb-0 datatable">
                                <thead>
                                    <tr>
                                        <th>
                                            <label class="container-checkbox">
                                                <input type="checkbox">
                                                <span class="checkmark"></span>
                                            </label>
                                        </th>
                                        <th>Full Name</th>
                                        <th>Title</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Tag List</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-start checkbox">
                                            <label class="container-checkbox">
                                                <input type="checkbox">
                                                <span class="checkmark"></span>
                                            </label>
                                        </td>
                                       
                                        <td>  
                                          jivan subedi
                                        </td>
                                        <td>Facility Manager </td>
                                        <td>
                                            875455453
                                        </td>
                                        <td>email@email.com</td>
                                        <td><span class="badge badge-gradient-success">Sample_data</span></td>
                                        <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <a class="dropdown-item" href="">Edit</a>
                                                    <a class="dropdown-item" href="">Delete</a>
                                                    
                                                </div>
                                            </div>
                                        </td>
                                    </tr>

                                </tbody>
                            </table>
                           
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

</div>

@endsection