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

                    <input type="file" name="" id="file" style="display: none;"
                        multiple accept=".jpg , .png, .csv, .doc, .docx, .xls, .txt">
                </div>
                <div class="col">

                    <button class="btn btn-primary" id="startUpload"
                        value="{{ $leadPersonalData->id }}">Start Upload</button>
                </div>
                <div class="col">

                    <button class="btn btn-warning" id="cancelUpload">Cancel Upload</button>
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
        <div class="card-body" id="filesView">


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
    $('#cancelUpload').click(function() {
        stop = true;
    });
    input.onchange = () => {
        let file = input.files;
        for (let i = 0; i < file.length; i++) {
            if (files.every(e => e.name !== file[i].name)) {
                if (file[i].type == "text/plain" || file[i].type == "image/jpeg" || file[i].type == "image/png" ||
                    file[i].type == "application/pdf" || file[i].type ==
                    "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" || file[i].type ==
                    "text/csv" || file[i].type ==
                    "application/vnd.openxmlformats-officedocument.wordprocessingml.document" || file[i].type ==
                    "application/msword") {
                    if ((file[i].size / 1024) / 1024 <= 5) {
                        files.push(file[i]);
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

                        toastr["error"]("File size shouldn't more than 5MB.");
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

            for (let i = 0; i < files.length; i++) {
                let xhr = new XMLHttpRequest();
                let from = new FormData();
                from.append('description', $(".description:eq(" + i + ")").val());
                from.append('type', $(".type:eq(" + i + ")").val());
                from.append('_token', '{{ csrf_token() }}');
                from.append('file', files[i]);
                from.append('id', $('#startUpload').val());
                xhr.open('POST', '/client/document/upload', true);
                xhr.getResponseHeader('content-type', 'application/x-www-form-urlencoded');

                xhr.onload = function() {
                    if (this.status == 200) {
                        let obj = JSON.parse(this.responseText);

                        if (obj.error == true) {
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

                            toastr["success"](obj.status);

                            deleteFile(i);
                            showfile();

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

        files.splice(index, 1);


        showfile();

    }
    $(document).ready(function() {
        $('.documentType').click(function() {
            $('#startUpload').val($(this).val());
            $.ajax({
                type: 'GET',
                url: '/client/document/fetch/' + $(this).val(),
                success: function(response) {
                    console.log(response)
                    let top = `    <table class="table table-striped table-nowrap  mb-0 ">
                                    <thead>
                                        <tr>
                                            <th>Uploaded on</th>
                                            <th>File Name</th>
                                            <th>Document Type</th>
                                            <th>Description</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;

                    let bottom = `</tbody>
                                </table>`;
                    let main = '';
                    response.forEach(element => {
                        let path = element.path.split('/');
                        let date = new Date(element.created_at);
                        date = date.getFullYear() + "/" + date.getMonth() + "/" +
                            date.getDate() + " " + date.getHours() + ":" + date
                            .getMinutes();
                        main += `<tr><td>${date}</td><td>${path[2]}</td><td>${element.type}</td><td>${element.description}</td>
                                                <td class="text-center">
                                            <div class="dropdown dropdown-action">
                                                <a href="" class="action-icon dropdown-toggle"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class='bx bx-dots-vertical-rounded'></i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    <button type="button" class="dropdown-item Download">Download</button>
                                                    <button type="button" class="dropdown-item edit" data-bs-toggle="modal" data-bs-target="#edit_branch">Edit</button>
                                                    <button type="button" class="dropdown-item delete" data-bs-toggle="modal" data-bs-target="#deleteBranch">Delete</button>
                                                </div>
                                            </div>
                                        </td></tr>`;
                    });
                    if (main == "") {
                        $('#filesView').html(
                            '<div class="bg-light ps-4 pt-4 pb-4 pe-4 d-flex align-items-center" style="border-radius: 5px; height:100%;">' +
                            '<p class="text-success">No documents uploaded yet.</p>' +
                            '</div>')
                    } else {
                        $('#filesView').html(top + main + bottom)
                    }
                }
            })
        });
    });
</script>
