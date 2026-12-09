// Refreshes the history to show the latest changes
$('#historyModal').on('shown.bs.modal', function () {
    $("#historyContent").load("locationHistory.php");
});

// Delete history
$(document).on("click", ".deleteBtn", function (e) {
    e.preventDefault();

    let id = $(this).data('id');

    $.post("locationHistory.php", { deleteID: id }, function () {
        $("#historyContent").load("locationHistory.php");
    });
});