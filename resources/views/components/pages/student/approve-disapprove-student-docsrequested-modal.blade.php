<!--begin::Modal Content-->
<div class="modal fade" id="approveDisapproveDocsRequestModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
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
                    <form class="form "  id="approve-document-request-form">
                        
                        <!--end::Heading-->
                       
                        <div class="form-group row">
                            <input type="hidden" id="requestDocsID" />
                            <label class="col-xl-4 col-md-4 text-right col-form-label">To be claim on</label>
                            <div class="col-xl-6 col-md-6">
                            <div class="input-group input-group-lg ">
                                <input class="form-control form-control-lg " type="text" value="<?php echo date('Y-m-d'); ?>" id="date_claim" readonly required/>
                                </div>
                            </div>
                        </div>
                        
                        <div class="separator separator-dashed my-10"></div> 
                    </form>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary font-weight-bold" id="approveStudentRequestedDocumentsButtonModal">Submit</button>
            </div>
        </div>
    </div>
</div>
