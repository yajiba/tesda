<!--begin::Modal Content-->
<div class="modal fade" id="viewGradesModal" tabindex="-1" role="dialog" aria-labelledby="viewGradesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewGradesModalLabel">Grades</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="datatable datatable-bordered datatable-head-custom" id="gradesTable">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="d-flex align-items-center">
                            <span class="mr-2">Show</span>
                            <select class="form-control form-control-sm" style="width: 75px;">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="ml-2">entries</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="mr-2">Search:</span>
                            <input type="search" class="form-control form-control-sm" placeholder="">
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 50px">#</th>
                                    <th>Category</th>
                                    <th>Description</th>
                                    <th style="width: 100px">Grade</th>
                                    <th style="width: 100px">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody id="gradesTableBody">
                                <!-- Table rows will be dynamically populated -->
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mt-4">
                        <div>
                            Showing <span id="showing-entries">1 to 8 of 8</span> entries
                        </div>
                        <div class="datatable-pager">
                            <ul class="datatable-pager-nav">
                                <li><a title="First" class="datatable-pager-link datatable-pager-link-first"><i class="flaticon2-fast-back"></i></a></li>
                                <li><a title="Previous" class="datatable-pager-link datatable-pager-link-prev"><i class="flaticon2-back"></i></a></li>
                                <li><a class="datatable-pager-link datatable-pager-link-number active">1</a></li>
                                <li><a title="Next" class="datatable-pager-link datatable-pager-link-next"><i class="flaticon2-next"></i></a></li>
                                <li><a title="Last" class="datatable-pager-link datatable-pager-link-last"><i class="flaticon2-fast-next"></i></a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
