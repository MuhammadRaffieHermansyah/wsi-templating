// Call the dataTables jQuery plugin
$(document).ready(function() {
  $('#dataTable').DataTable({
    "dom": '<"row mx-0"<"col-sm-12 col-md-6 d-flex align-items-center px-0"f l><"col-sm-12 col-md-6 px-0"r>>t<"row mx-0 mt-3"<"col-sm-12 col-md-6 px-0"i><"col-sm-12 col-md-6 px-0"p>>',
    "language": {
      "search": "",
      "searchPlaceholder": "Cari data...",
      "lengthMenu": "_MENU_",
    }
  });
});
