
function loadSpecialties(category_id) {
    const specialtySelect = document.getElementById("specialty_id");
    specialtySelect.innerHTML = '<option value="">--Loading--</option>';
    specialtySelect.disabled = true;

    if (!category_id) {
        specialtySelect.innerHTML = '<option value="">--Select Category First--</option>';
        return;
    }

    $.ajax({
        url: "../admin/get_specialities.php",
        type: "POST",
        data: { category_id: category_id },
        success: function(data) {
            specialtySelect.innerHTML = data;
            specialtySelect.disabled = false;
        },
        error: function() {
            specialtySelect.innerHTML = '<option value="">--Error Loading--</option>';
        }
    });
}
