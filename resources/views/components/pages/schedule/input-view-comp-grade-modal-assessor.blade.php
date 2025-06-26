<!--begin::Modal Content-->
<script>
    var assetPath = '{{ asset('assets/js/Header.png') }}';
</script>
<div class="modal fade" id="inputViewCompGradesAssessor" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Grades</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="mb-5">
                    <div class="row align-items-center">
                        <div class="col-md-9">
                            <div class="row align-items-center">
                                <div class="col-md-4 my-2 my-md-0">
                                    <div class="d-flex align-items-center">
                                        <label class="mr-3 mb-0 d-none d-md-block">Show:</label>
                                        <select class="form-control" id="kt_datatable_grades_length">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="input-icon">
                                <input type="text" class="form-control" placeholder="Search..." id="kt_datatable_grades_search">
                                <span><i class="flaticon2-search-1 text-muted"></i></span>
                            </div>
                        </div>
                    </div>
                </div>

                <input type="hidden" id="enrollIDtext_assessor" />
                <input type="hidden" id="allID_assessor"/>

                <div class="datatable datatable-bordered datatable-head-custom" id="kt_datatable_grades">
                    <table class="table">
                        <thead>
                            <tr>
                                <th title="Field #1">#</th>
                                <th title="Field #2">Category</th>
                                <th title="Field #3">Description</th>
                                <th title="Field #4">Grade</th>
                                <th title="Field #5">ACTIONS</th>
                            </tr>
                        </thead>
                        <tbody id="addAssessorGradeTablebody">
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center flex-wrap mt-5">
                    <div class="d-flex align-items-center py-3">
                        <div class="d-flex align-items-center">
                            <span class="text-muted mr-2">Showing</span>
                            <span class="text-muted" id="kt_datatable_grades_info"></span>
                        </div>
                    </div>
                    <div id="kt_datatable_grades_paginate">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="saveEnrolleeGrades_assessor">Save</button>
            </div>
        </div>
    </div>
</div>

<style>
.datatable.datatable-bordered > .datatable-table > .datatable-head th,
.datatable.datatable-bordered > .datatable-table > .datatable-body td {
    border: 1px solid #EBEDF3;
}

.datatable.datatable-head-custom > .datatable-table > .datatable-head .datatable-row > .datatable-cell {
    background-color: #F3F6F9;
    color: #3F4254;
}

.datatable-cell {
    padding: 1rem;
}
</style>
