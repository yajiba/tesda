$(function() {
    'use strict';

    // Initialize recent assessments table if it exists
    var table = $('#recent_assessments_table');
    if (table.length) {
        table.DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: window.location.origin + '/assessor/recent-assessments',
                type: 'GET'
            },
            columns: [
                { data: 'student_name', name: 'student_name' },
                { data: 'qualification', name: 'qualification' },
                { data: 'status', name: 'status' },
                { data: 'date', name: 'date' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false }
            ],
            order: [[3, 'desc']],
            pageLength: 5,
            lengthMenu: [5, 10, 25]
        });
    }
});
