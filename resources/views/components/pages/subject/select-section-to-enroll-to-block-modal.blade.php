<!--begin::Modal Content-->
<style>
    .modal-content {
        max-height: 70vh;
        overflow-y: auto;
    }
</style>
<!--begin::Modal Content-->
<div class="modal fade" id="selectSectionToEnrollToBlockModal" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Enroll to Block</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <form class="form pt-9" id="enrollToBlockForm">
                    <div class="form-group mb-8 alert-area-display"> </div>

                    <input type="hidden" id="selectedAdvisingIDBlock" />
                    
                    <!-- Section Selection -->
                    <div class="form-group row">
                        <label class="col-form-label text-right col-lg-3 col-sm-12">Section</label>
                        <div class="col-lg-9 col-md-9 col-sm-12">
                            <select id="listOfSectionsBlock" class="form-control selectpickerSectionBlock" data-size="5" data-live-search="true">
                                <option value="">Select Section</option>
                            </select>
                            <span class="form-text text-muted">Select a section to enroll the student to block</span>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="enrollToBlockSelectButton">Enroll</button>
            </div>
        </div>
    </div>
</div>
