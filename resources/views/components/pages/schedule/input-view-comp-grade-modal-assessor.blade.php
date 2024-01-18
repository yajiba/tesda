<!--begin::Modal Content-->
<script>
    var assetPath = '{{ asset('assets/js/Header.png') }}';
</script>
<div class="modal fade" id="inputViewCompGradesAssessor" tabindex="-1" role="dialog" aria-labelledby="staticBackdrop"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Gradesss</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">
                <div data-scroll="true" data-height="600">
                    <input type="hidden" id="enrollIDtext_assessor" />
                    <input type="hidden" id="allID_assessor"/>
                    <form class="form pt-9" id="inputEnrolleeGradeForm">
                        <div class="form-group mb-8 alert-area-display"> </div>
                        <table class="table datatable  datatable-bordered  datatable-head-custom" id="enrolleegrades-assessor-table">
                        </table>
                    </form> 
                </div>     
            </div>
            <div class="modal-footer">
                <button id="exportT" type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Export</button>
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="saveEnrolleeGrades_assessor">Save</button>
            </div>
        </div>
    </div>
</div>
