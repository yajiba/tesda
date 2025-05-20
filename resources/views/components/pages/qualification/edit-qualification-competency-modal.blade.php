<!--begin::Modal Content-->
<div class="modal fade" id="editQualificationCompModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document"> <!-- ⬅️ Changed modal-lg to modal-md -->
        <div class="modal-content shadow-lg rounded">
            
            <!-- Modal Header -->
            <div class="modal-header bg-primary text-white py-2"> <!-- ⬅️ Reduced padding -->
                <h6 class="modal-title font-weight-bold" id="modalTitle">
                    <i class="fas fa-cogs mr-2"></i> Edit Competency
                </h6>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-3"> <!-- ⬅️ Reduced padding -->
                <form id="editQualificationCompetencyForm">
                    <input type="hidden" id="equalid" />
                    
                    <!-- Category Selection -->
                    <div class="form-group">
                        <label class="font-weight-bold">Category</label>
                        <select class="form-control custom-select" id="ecomp_category">
                            <option value="Basic Competencies">Basic Competencies</option>
                            <option value="Common Competencies">Common Competencies</option>
                            <option value="Core Competencies">Core Competencies</option>
                        </select>
                    </div>

                    <!-- Description Input -->
                    <div class="form-group">
                        <label class="font-weight-bold">Description</label>
                        <input class="form-control form-control-sm" type="text" id="ecomp_desc"
                            placeholder="Enter description..." />
                    </div>
                </form>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer p-2 d-flex justify-content-between"> <!-- ⬅️ Reduced padding -->
                <button type="button" class="btn btn-sm btn-outline-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i> Cancel
                </button>
                <button type="button" class="btn btn-sm btn-success" id="saveChangesQualificationCompetency">
                    <i class="fas fa-save"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>
