"use strict";

// Admin Dashboard and DataTables Scripts
var KTDatatablesAdmin = (function() {
    // Admin-specific datatable initializations can go here

    return {
        init: function() {
            // Initialize admin datatables when needed
            console.log('Admin datatables initialized');
        }
    };
})();

// Initialize when document is ready
jQuery(document).ready(function() {
    KTDatatablesAdmin.init();
});
