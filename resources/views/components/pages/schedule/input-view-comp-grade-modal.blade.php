<!-- Begin::Modal -->
<div class="modal fade" id="inputViewCompGrades" tabindex="-1" aria-labelledby="modalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title d-flex align-items-center">
                    <i class="fas fa-graduation-cap me-2"></i> Grades
                </h5>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">
                <br/>
                <input type="hidden" id="enrollIDtext">
                <input type="hidden" id="allID">

                <!-- Table Container -->
                <div class="table-responsive">
                    <table class="table table-bordered table-striped" id="enrolleegrades-table"></table>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Close
                </button>
                <button type="button" class="btn btn-success" id="saveEnrolleeGrades">
                    <i class="fas fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
