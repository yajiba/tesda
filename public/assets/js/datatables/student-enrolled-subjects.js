function baseUrlAction(){
    return location.protocol + "//" + location.host + "";
}

$(function() {
    var studentEnrolledSubjects_colDefs = [
        { width: '100px', targets: [0] },
        { width: '100px', targets: [1] },
        { width: '100px', targets: [2] },
        { width: '100px', targets: [3] },
        { width: '100px', targets: [4] },
        { width: '100px', targets: [5] },
        { width: '100px', targets: [6] },
        { width: '100px', targets: [7] },
    ];

    var studentEnrolledSubjects_cols = [
        { data: 'subj_code', name: 'subj_code', title: 'Subject Code', width: '150px' },
        { data: 'subj_description', name: 'subj_description', title: 'Subject Description', width: '200px' },
        { data: 'units', name: 'units', title: 'Units', width: '100px' },
        { data: 'semester', name: 'semester', title: 'Semester', width: '100px' },
        { data: 'school_year', name: 'school_year', title: 'School Year', width: '120px' },
        { data: 'status_label', name: 'status_label', title: 'Status', width: '120px' },
        { data: 'grade_label', name: 'grade_label', title: 'Grade', width: '100px' },
        {
            data: 'id',
            name: 'id',
            title: 'Action',
            width: '100px',
            render: function(data, type, row) {
                return '<button type="button" class="btn btn-sm btn-light-primary view-subject-details" data-id="' + data + '">View</button>';
            }
        }
    ];

    $('#studentEnrolledSubjects-tables').DataTable({
        responsive: true,
        processing: true,
        serverSide: true,
        ajax: {
            url: baseUrlAction() + '/student/enrolled-subjects',
            data: function(d) {
                d.user_id = $('#user').val();
            }
        },
        columnDefs: studentEnrolledSubjects_colDefs,
        order: [[0, 'asc']],
        columns: studentEnrolledSubjects_cols,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    });

    // Handle view subject details
    $('#studentEnrolledSubjects-tables').on('click', '.view-subject-details', function() {
        var subjectId = $(this).data('id');
        // You can implement modal or redirect to subject details page
        console.log('View subject details for ID:', subjectId);
    });
});
