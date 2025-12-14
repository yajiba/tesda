"use strict";

// Assessment Office - Trainer List DataTable
jQuery(document).ready(function($) {
    // Trainer List Column Definitions
    var trainer_colDefs = [
        { width: '50px', targets: [0] },
        { width: '50px', targets: [1] },
        { width: '50px', targets: [2] },
        { width: '30px', targets: [3] },
        { width: '20px', targets: [4] },
        { width: '30px', targets: [5] },
    ];

    // Trainer List Columns
    var trainer_cols = [
        { data: 'lname', name: 'lname', title: 'Last Name' },
        { data: 'fname', name: 'fname', title: 'First Name' },
        { data: 'mname', name: 'mname', title: 'Middle Name' },
        { data: 'email', name: 'email', title: 'Email' },
        {
            data: 'status',
            name: 'status',
            title: 'Status',
            render: function(data, type, row) {
                if (data == 1) {
                    return '<span class="label label-lg font-weight-bold label-light-success label-inline">Active</span>';
                } else {
                    return '<span class="label label-lg font-weight-bold label-light-danger label-inline">Inactive</span>';
                }
            }
        },
        {
            data: null,
            title: 'ACTIONS',
            sortable: false,
            render: function(data, type, row) {
                return `
                <div id="table-action" class="d-flex">
                    <div data-toggle="tooltip" title="View Schedules" data-placement="left">
                        <a href="/assessment-office/trainer/schedules/${data.id}" class="table-action">
                            <i class="la la-list text-info icon-lg"></i>
                        </a>
                    </div>
                </div>
                `;
            }
        }
    ];

    // Initialize Assessment Office Trainer DataTable
    if ($('#assessment-office-trainer-table').length) {
        var table_assessment_office_trainer = $('#assessment-office-trainer-table').DataTable({
            responsive: true,
            processing: true,
            serverSide: true,
            ajax: '/assessment-office/trainer-list',
            columnDefs: trainer_colDefs,
            order: [], // Use server-side ordering (ID DESC)
            columns: trainer_cols,
            language: {
                processing: '<i class="fas fa-spinner fa-spin fa-3x fa-fw text-primary"></i><span class="sr-only">Loading...</span>'
            }
        });
    }
});
