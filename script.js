$(document).ready(function () {

    new DataTable('#employeeTable', {
        layout: {
            topStart: {
                buttons: ['excel', 'csv', 'print']
            }
        }
    });

});