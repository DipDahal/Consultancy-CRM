@extends('layouts.main')
@section('mainContainer')
    <div class="page-wrapper">

        <div class="content container-fluid">
            <div class="crms-title row bg-white">
                <div class="col ">
                    <h3 class="page-title m-0">
                        <span class="page-title-icon bg-gradient-primary text-white me-2">
                            <i class='bx bxs-buildings'></i>
                        </span> Visa Manager
                    </h3>
                </div>
                <div class="col text-end">
                    <ul class="breadcrumb bg-white float-end m-0 ps-0 pe-0">
                        <li class="breadcrumb-item"><a href="/{{url('/home')}}">Dashboard</a></li>
                        <li class="breadcrumb-item active">visa</li>
                    </ul>
                </div>
            </div>

            <div class="page-header pt-3 mb-0 ">
                <div class="row">
                    <div class="col buttonsprint">

                    </div>
                    <div class="col text-end">
                        <ul class="list-inline-item ps-0">
                            <li class="list-inline-item">
                                <button
                                    class="add btn btn-gradient-primary font-weight-bold text-white todo-list-add-btn btn-rounded"
                                    data-bs-toggle="modal" data-bs-target="#addchecklist">Add Type</button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>


            <div class="row">
                <div class="col-md-12">
                    <div class="card mb-0">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-nowrap custom-table mb-0 customDatatable">
                                    <thead>
                                        <tr>
                                            <th>Id</th>
                                            <th>Visa Category</th>
                                            <th>Immigration Fee</th>
                                            <th>Service Charge</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($visa as $visa)
                                            <tr>

                                                <td>{{ 'VTI' . sprintf('%04d', $visa->id) }}</td>
                                                <td>{{ $visa->type . ' subclass(' . $visa->class . ')' }}</td>
                                                <td>${{ $visa->ImmigrationFee }}</td>
                                                <td>${{ $visa->serviceFee }}</td>

                                                <td class="text-center">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="" class="action-icon dropdown-toggle"
                                                            data-bs-toggle="dropdown" aria-expanded="false"><i
                                                                class='bx bx-dots-vertical-rounded'></i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">


                                                            <button type="button" value="{{ $visa->id }}"
                                                                class="dropdown-item edit-checklist" id=""
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editchecklist">Edit</button>

                                                            <button type="button" value="{{ $visa->id }}"
                                                                class="dropdown-item documentType"
                                                                data-bs-target="#documenttype"
                                                                data-bs-toggle="modal">Document</button>
                                                            <button type="button" value="{{ $visa->id }}"
                                                                class="dropdown-item delete-checklist"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deletechecklist">Delete</button>

                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach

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
    <div class="modal right fade" id="addchecklist" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Add Visa Type</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/visa/types">
                                @csrf
                                <h4>Details</h4>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label"> Visa Type</label>
                                        <input class="form-control" type="text" name="type" placeholder="Type">
                                        <span class="text-danger">
                                            @error('type')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col">
                                        <label class="col-form-label">Sub Class</label>
                                        <input class="form-control" type="text" name="class" placeholder="sub class">
                                        <span class="text-danger">
                                            @error('class')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="form-label">Immigration Fee</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text">$</span>
                                            <input type="text" class="form-control"
                                                aria-label="Amount (to the nearest dollar)" name="immigrationFee">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Service Charge</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text">$</span>
                                            <input type="text" class="form-control"
                                                aria-label="Amount (to the nearest dollar)" name="serviceCharge">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">Checklist</label>
                                        <input class="form-control checklistitem" name="checklist[]"type="text"
                                            placeholder="checklist">
                                        <div class="col AddInput">

                                        </div>
                                        <button type="button" class="btn btn-primary mt-2 inputAddBtn">Add</button>

                                    </div>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" name="submit" id="submitAdd"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal right fade" id="editchecklist" tabindex="-1" role="dialog" aria-modal="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-center">Edit Visa Type</h4>
                    <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form method="POST" action="{{ url('/') }}/updateVisaTypes">
                                @csrf
                                @method('PUT')
                                <h4>Details</h4>
                                <div class="form-group row">
                                    <input type="hidden" name="id" id="id">
                                    <div class="col">
                                        <label class="col-form-label"> Visa Type</label>
                                        <input class="form-control" type="text" name="type" placeholder="Type"
                                            id="type">
                                        <span class="text-danger">
                                            @error('type')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                    <div class="col">
                                        <label class="col-form-label">Sub Class</label>
                                        <input class="form-control" type="text" name="class"
                                            placeholder="sub class" id="class">
                                        <span class="text-danger">
                                            @error('class')
                                                {{ $message }}
                                            @enderror
                                        </span>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label for="" class="form-label">Immigration Fee</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text">$</span>
                                            <input type="text" class="form-control"
                                                aria-label="Amount (to the nearest dollar)" name="immigrationFee"
                                                id="immigrationFee">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                    </div>
                                    <div class="col">
                                        <label for="" class="form-label">Service Charge</label>
                                        <div class="input-group mb-3">
                                            <span class="input-group-text">$</span>
                                            <input type="text" class="form-control"
                                                aria-label="Amount (to the nearest dollar)" name="serviceCharge"
                                                id="serviceCharge">
                                            <span class="input-group-text">.00</span>
                                        </div>
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col">
                                        <label class="col-form-label">Checklist</label>
                                        <input class="form-control checklistitem" name="checklist[]"type="text"
                                            placeholder="checklist">
                                        <div class="col AddInput">

                                        </div>
                                        <button type="button" class="btn btn-primary mt-2 inputAddBtn">Add</button>

                                    </div>
                                </div>
                                <div class="text-center py-3">
                                    <button type="submit" name="submit" id="submitAdd"
                                        class="border-0 btn btn-primary btn-gradient-primary btn-rounded">Save</button>&nbsp;&nbsp;
                                    <button type="button" class="btn btn-secondary btn-rounded">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="success" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <p id="successText">{{ session('status') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" id="closeAlert" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade " id="deletechecklist" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    Do you really want to delete ?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="closeDelete">No</button>
                    <a href="" class="btn btn-primary" id="deletebutton">Yes</a>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="documenttype" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl" role="document">
            <div class="modal-content">
                <div class="col">
                    <div class="info bg-primary ms-2 mt-2 me-2 mb-2 text-white rounded pt-1 ps-1 pb-1 pe-1">
                        <div>
                            <h4>
                                <strong>Info!</strong>
                            </h4>
                        </div>
                        <div>
                            <p>The supported mime types for the documents are Images, Word, TXT, PDF and
                                Excel files.</p>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-header">
                            Upload New document To server
                        </div>
                        <div class="card-body">

                            <div class="row">
                                <div class="col">
                                    <button class="btn btn-success" id="addFiles">Add files</button>

                                    <input type="file" name="" id="file" style="display: none;" multiple
                                        accept=".jpg , .png, .csv, .doc, .docx, .xls, .txt">
                                </div>
                                <div class="col">

                                    <button class="btn btn-primary" id="startUpload" value="">Start Upload</button>
                                </div>
                                <div class="col">

                                    <button class="btn btn-warning" id="cancelUpload" >Cancel Upload</button>
                                </div>
                            </div>
                            <div class="col mt-2">
                                <ul class="list-group list-group-flush " id="fileContainer">


                                </ul>

                            </div>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-header">
                            Uploaded files
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-1"><img
                                                src="https://images.pexels.com/photos/1386604/pexels-photo-1386604.jpeg"
                                                class="rounded" width="60px" height="60px" style="object-fit:cover;">
                                        </div>
                                        <div class="col ms-2 d-flex flex-column justify-content-center">

                                            <span>images.jpg</span>
                                        </div>
                                        {{-- <div class="col-1 progress">
                                            <div class="progress-bar" role="progressbar" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div> --}}
                                        <div class="col-2">
                                            <button class="btn btn-danger text-white">Delete</button>
                                        </div>

                                    </div>
                                </li>
                                <li class="list-group-item">A second item</li>
                                <li class="list-group-item">A third item</li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        let stop = false;
        var files = [];
        let button = document.getElementById('addFiles');
        let input = document.getElementById('file');
        let container = document.getElementById('fileContainer');
        button.onclick = () => {
            input.click();
        }
        $('#cancelUpload').click(function(){
            stop=true;
        });
        input.onchange = () => {
            let file = input.files;
            for (let i = 0; i < file.length; i++) {
                if (files.every(e => e.name !== file[i].name)) {
                    if(file[i].type == "text/plain" || file[i].type == "image/jpeg" || file[i].type == "image/png"||file[i].type == "application/pdf"||file[i].type == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || file[i].type == "text/csv"||file[i].type == "application/vnd.openxmlformats-officedocument.wordprocessingml.document" || file[i].type == "application/msword"){
                        if((file[i].size/1024)/1024 <=5){
                            files.push(file[i]);
                        }else{
                            toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"]("File size shouldn't more than 5MB.");
                        }

                    }else{
                                toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"]('Unsupported format. The supported format are jpg,png,txt,excel,pdf and word.');
                    }
                }
            }

            showfile();
        }

        function showfile() {
            let fileshow = '';
            // console.log(files);
            files.forEach((e, i) => {
                console.log(files);
                let type = "";
                if (e.type == "image/jpeg" || e.type == "image/png") {
                    type = URL.createObjectURL(e)
                } else if (e.type == "text/plain") {
                    type = '{{ asset('assets/img/txt.png') }}';
                } else if (e.type == "application/pdf") {
                    type = '{{ asset('assets/img/pdf.png') }}';
                } else if (e.type == "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || e
                    .type == "text/csv") {
                    type = '{{ asset('assets/img/excel.png') }}';

                } else if (e.type == "application/vnd.openxmlformats-officedocument.wordprocessingml.document" || e
                    .type == "application/msword") {
                    type = '{{ asset('assets/img/word.png') }}';
                } else {

                }
                fileshow += `  <li class="list-group-item" style="padding-bottom: -1rem;">
                                        <div class="row">
                                            <div class="col-1" ><img src="${type}" class="rounded" width="60px" height="60px" style="object-fit:cover;"></div>
                                            <div class="col ms-2 ">
                                                <span>${e.name}</span>
                                                <div class="form-group row">
                                                    <div class="col">
                                                <select name="" id="" class="form-control type">
                                                    <option value="passport">Passport</option>
                                                    <option value="Academic Documents">Academic Documents</option>
                                                    <option value="English language profiency">English language profiency</option>
                                                    <option value="visa">visa</option>
                                                    <option value="Work Experience">Work Experience</option>
                                                    <option value="OHSC">OHSC</option>
                                                    <option value="financial documents">financial documents</option>
                                                    <option value="Marriage Documents">Marriage Documents</option>
                                                    <option value="Forms">Forms</option>
                                                    <option value="Medical">Medical</option>
                                                    <option value="Receipt">Receipt</option>
                                                    <option value="Offer letter">Offer letter</option>
                                                    <option value="COE">COE</option>
                                                    <option value="other">other</option>
                                                </select>
                                            </div>
                                                <div class="col">
                                                    <input type="text" name="" id="" class="form-control description" placeholder="description">
                                                </div>
                                            </div>

                                            </div>
                                            <div class="col-2 d-flex align-items-center" >
                                                <button class="btn btn-danger text-white " onclick="deleteFile(${i})">Delete</button>
                                            </div>

                                        </div>

                                    </li>`;



            });
            container.innerHTML = fileshow;

            $('#startUpload').click(function() {
                // stop = false;
                console.log(files);
                for(let i = 0; i< files.length; i++ ){
                      let xhr = new XMLHttpRequest();
                    let from = new FormData();
                    from.append('description', $(".description:eq(" + i + ")").val());
                    from.append('type', $(".type:eq(" + i + ")").val());
                    from.append('_token', '{{ csrf_token() }}');
                    from.append('file', files[i]);
                    from.append('id', $('#startUpload').val());
                    xhr.open('POST', '/visa/types/upload', true);
                    xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');

                    xhr.onload = function() {
                        if (this.status == 200) {
                            let obj = JSON.parse(this.responseText);

                            if(obj.error == true){
                                toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"](obj.status);

                            }else{

                                toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["success"](obj.status);
                            // deleteFile(i);
                            // delete files[i];
                            // deleteFile(i);
                            // files = files.filter(function () { return true });
                            // showfile();

                            // files.splice(i,1);
                            deleteFile(i);
                            showfile();
                            console.log(obj.status);
                        }

                        } else {
                            toastr.options = {
                                "closeButton": true,
                                "debug": false,
                                "newestOnTop": false,
                                "progressBar": true,
                                "positionClass": "toast-top-right",
                                "preventDuplicates": false,
                                "onclick": null,
                                "showDuration": "300",
                                "hideDuration": "1000",
                                "timeOut": "5000",
                                "extendedTimeOut": "1000",
                                "showEasing": "swing",
                                "hideEasing": "linear",
                                "showMethod": "fadeIn",
                                "hideMethod": "fadeOut"
                            }

                            toastr["error"]('Some error occured!')
                        }
                    }

                    xhr.send(from);

                }

            });

        }

        function deleteFile(index) {
            //  files.slice(0,index);
            files.splice(index,1);
            //  delete files[index];
            //  files = files.filter(function(e) { return e.trim() != ''; });
             console.log(files);

            showfile();

        }
        $(document).ready(function() {
            @if (session('status'))
                $('#success').modal('show');
            @endif
            $('.inputAddBtn').click(function() {

                let innerHtml = `<div class="row mt-2 checklist" >
                                                <div class="col" style="width: 90%">
                                                    <input type="text" class="form-control checklistitem" name="checklist[]" placeholder="Checklist">
                                                </div>
                                                <div  style="width: 10%">

                                                    <button type="button" class="btn btn-danger  remove" style="font-size:30; ">x</button>
                                                </div>
                                            </div>`;
                $('.AddInput').append(innerHtml);
                $('.remove').click(function() {
                    $($('.checklist')[$(this).index()].remove());
                });
            })


            $('.delete-checklist').click(function() {

                const checklistId = $(this).val();

                $("#deletebutton").attr("href", "/deletevisatype/" + checklistId);

            })
            $('.edit-checklist').click(function() {
                const checklistId = $(this).val();

                $.ajax({
                    type: 'GET',
                    url: "/visa/types/" + checklistId,
                    success: function(response) {
                        $('#id').val(response.visa.id);
                        $('#type').val(response.visa.type);
                        $('#class').val(response.visa.class);
                        $('#immigrationFee').val(response.visa.ImmigrationFee);
                        $('#serviceCharge').val(response.visa.serviceFee);
                        const visaResponse = response.visa.checklist.split(",");
                        if (visaResponse.length == 1) {
                            $('.AddInput').html(" ");
                            $('.checklistitem').val(visaResponse[0]);
                        } else {
                            for (let i = 0; i < visaResponse.length; i++) {

                                if (i == 0) {
                                    $('.checklistitem').val(visaResponse[i]);
                                } else {
                                    let innerHtml =
                                        `<div class="row mt-2 checklist" >
                                                <div class="col" style="width: 90%">
                                                    <input type="text" class="form-control checklistitem" name="checklist[]" placeholder="Checklist" value='` +
                                        visaResponse[i] + `'>
                                                </div>
                                                <div  style="width: 10%">

                                                    <button type="button" class="btn btn-danger  remove" style="font-size:30; ">x</button>
                                                </div>
                                            </div>`;
                                    $('.AddInput').append(innerHtml);
                                    $('.remove').click(function() {
                                        $($('.checklist')[$(this).index()].remove());
                                    });

                                }
                            }

                        }

                    }

                })
            });


            $('#closeAlert').click(function() {
                $('#success').modal('hide');
            })
            $('#closeDelete').click(function() {
                $('#deleteBranch').modal('hide');
            });
            $('.documentType').click(function() {
                $('#startUpload').val($(this).val());
            });
        });
    </script>
@endsection
