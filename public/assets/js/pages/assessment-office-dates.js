"use strict";

let assessmentDatesTable;

$(document).ready(function () {
    // Initialize DataTable
    initializeDataTable();

    // Add New Assessment Date Button
    $("#btnAddAssessmentDate").on("click", function () {
        resetForm();
        $("#assessmentDateModalTitle").text("Add New Assessment Date");
        $("#assessment_date_id").val("");
        $("#assessmentDateModal").modal("show");
    });

    // Submit Assessment Date Form
    $("#assessmentDateForm").on("submit", function (e) {
        e.preventDefault();

        const assessmentDateId = $("#assessment_date_id").val();
        const formData = $(this).serialize();
        const submitBtn = $("#btnSaveAssessmentDate");
        const originalText = submitBtn.html();

        submitBtn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

        const url = assessmentDateId
            ? `/assessment-office/assessment-dates/${assessmentDateId}/update`
            : "/assessment-office/assessment-dates/store";

        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            success: function (response) {
                if (response.status === "success") {
                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: response.message,
                        confirmButtonColor: "#3699FF",
                        timer: 2000,
                    });

                    $("#assessmentDateModal").modal("hide");
                    assessmentDatesTable.ajax.reload();
                    resetForm();
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: response.message || "Failed to save assessment date",
                        confirmButtonColor: "#F64E60",
                    });
                }
            },
            error: function (xhr) {
                let errorMessage = "Failed to save assessment date";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: "error",
                    title: "Error!",
                    text: errorMessage,
                    confirmButtonColor: "#F64E60",
                });
            },
            complete: function () {
                submitBtn.prop("disabled", false).html(originalText);
            },
        });
    });

    // Edit Assessment Date
    $(document).on("click", ".btn-edit-assessment", function () {
        const assessmentId = $(this).data("id");
        loadAssessmentDate(assessmentId);
    });

    // Delete Assessment Date
    $(document).on("click", ".btn-delete-assessment", function () {
        const assessmentId = $(this).data("id");

        Swal.fire({
            title: "Are you sure?",
            text: "Do you want to delete this assessment date?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#F64E60",
            cancelButtonColor: "#E4E6EF",
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "Cancel",
        }).then((result) => {
            if (result.isConfirmed) {
                deleteAssessmentDate(assessmentId);
            }
        });
    });
});

// Initialize DataTable
function initializeDataTable() {
    assessmentDatesTable = $("#assessmentDatesTable").DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "/assessment-office/assessment-dates/datatable",
            type: "GET",
        },
        columns: [
            { data: "qualification_name", name: "qualification_name" },
            { data: "formatted_date", name: "formatted_date" },
            { data: "formatted_time", name: "formatted_time" },
            { data: "location", name: "location", defaultContent: "N/A" },
            { data: "semester_sy", name: "semester_sy" },
            { data: "created_by_name", name: "created_by_name" },
            {
                data: "actions",
                name: "actions",
                orderable: false,
                searchable: false,
            },
        ],
        order: [[1, "desc"]],
        responsive: true,
        language: {
            processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw text-primary"></i><span class="sr-only">Loading...</span>',
        },
    });
}

// Load Assessment Date for Editing
function loadAssessmentDate(assessmentId) {
    $.ajax({
        url: `/assessment-office/assessment-dates/${assessmentId}`,
        type: "GET",
        success: function (response) {
            if (response.status === "success") {
                const data = response.data;

                $("#assessment_date_id").val(data.id);
                $("#qualification_id").val(data.qualification_id);
                $("#assessment_date").val(data.assessment_date);
                $("#assessment_time").val(data.assessment_time || "");
                $("#location").val(data.location || "");
                $("#semester").val(data.semester || "");
                $("#school_year").val(data.school_year || "");
                $("#notes").val(data.notes || "");

                $("#assessmentDateModalTitle").text("Edit Assessment Date");
                $("#assessmentDateModal").modal("show");
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: "Failed to load assessment date details",
                confirmButtonColor: "#F64E60",
            });
        },
    });
}

// Delete Assessment Date
function deleteAssessmentDate(assessmentId) {
    $.ajax({
        url: `/assessment-office/assessment-dates/${assessmentId}/delete`,
        type: "POST",
        data: {
            _token: $('meta[name="csrf-token"]').attr("content"),
        },
        success: function (response) {
            if (response.status === "success") {
                Swal.fire({
                    icon: "success",
                    title: "Deleted!",
                    text: response.message,
                    confirmButtonColor: "#3699FF",
                    timer: 2000,
                });

                assessmentDatesTable.ajax.reload();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Error!",
                    text: response.message || "Failed to delete assessment date",
                    confirmButtonColor: "#F64E60",
                });
            }
        },
        error: function (xhr) {
            Swal.fire({
                icon: "error",
                title: "Error!",
                text: "Failed to delete assessment date",
                confirmButtonColor: "#F64E60",
            });
        },
    });
}

// Reset Form
function resetForm() {
    $("#assessmentDateForm")[0].reset();
    $("#assessment_date_id").val("");
}
