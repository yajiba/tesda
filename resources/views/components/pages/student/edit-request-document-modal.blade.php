<!--begin::Modal Content-->
<div class="modal fade" id="editRequestDocModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog  modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="requestDocLabel">Request Information</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div  data-height="600">
                    <form class="form "  id="edit-request-document-form">
                        <!--end::Heading-->
                        <div class="form-group row">
                            <input type="hidden" id="eID" value="" />
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Type</label>
                            <div class="col-xl-10 col-md-10">
                            <div class="input-group input-group-lg ">
                                    <select class="form-control form-control-lg " id="edoc_type" required >
                                        <option value="TOR">TOR</option>
                                        <option value="Honorable Dismissal">Honorable Dismissal</option>
                                        <option value="Good Moral Certificate">Good Moral Certificate</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group row">
                            <label class="col-xl-2 col-md-2 text-right col-form-label">Purpose</label>
                            <div class="col-xl-10 col-md-10">
                            <textarea class="form-control form-control-lg" cols="5" id="epurpose"></textarea>
                           
                            </div>
                        </div>
                        <div class="separator separator-dashed my-10"></div>
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary font-weight-bold" id="editrequestDocumentSubmit">Save</button>
            </div>
        </div>
    </div>
</div>
