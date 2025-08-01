<div class="modal fade right" id="compose-mail">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Compose New Mail</h4>
                <button type="button" class="btn-close xs-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body pb-0">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="card mb-0 border-0">
                            <div>
                                <form action="{{ url('/sendMail') }}" method="POST" id="emailForm"
                                enctype="multipart/form-data">
                                @csrf
                                    <div class="form-group">
                                        <label class="col-form-label control-margin-lable" > <b>To &nbsp;</b>
                                             </span>
                                        </label>
                                        <input type="email" placeholder="To" class="form-control control-margin" id="email" name="emailto">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label control-margin-lable" > <b>Template &nbsp;</b>
                                             </span>
                                        </label>
                                        <input type="text" placeholder="Choose Template" class="form-control control-margin" id="template" name="template">
                                    </div>
                                    <div class="form-group">
                                        <label class="col-form-label control-margin-lable" > <b>Subject &nbsp;</b>
                                             </span>
                                        </label>
                                        <input type="text" placeholder="Subject" class="form-control control-margin" id="subject" name="subject">
                                    </div>
                                    <div class="form-group .ck-editor__editable_inline" id="editor1">
                                        <textarea class="form-control" placeholder="Enter your message here" id="text-area" name="textarea"></textarea>
                                    </div>
                                    <div class="form-group mb-0">
                                        <div class="text-center">
                                            <button type="submit" form="emailForm" class="btn btn-primary"><span>Send</span> <i
                                                    class="fa fa-send m-l-5"></i></button>
                                            <button class="btn btn-success m-l-5" type="button"><span>Draft</span>
                                                <i class="fa fa-floppy-o m-l-5"></i></button>
                                            <button class="btn btn-danger m-l-5" type="button"><span>Delete</span>
                                                <i class="fa fa-trash-o m-l-5"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#text-area'))
        .catch(error => {
            console.error(error);
        });
</script>
<style>
    .ck-editor__editable_inline {
        min-height: 200px;
    }
</style>

<script src="assets/js/jquery-3.6.0.min.js"></script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/jquery.slimscroll.min.js"></script>

<script src="assets/plugins/summernote/dist/summernote-bs4.min.js"></script>


<script src="assets/js/theme-settings.js"></script>

<script src="assets/js/app.js"></script>

</body>

</html>
