$(document).ready(() => {
    setTimeout(() => {
        $(".alert-yoo").hide("fade");
    }, 5000);
});

// Preview staff photo
$('#photoBtn').click(() => {
    $('#photoInput').click();
});

$('#photoInput').change((e) => {
    const photo = e.target.files[0];
    if (photo) {
        let reader = new FileReader();
        reader.onload = function(event) {
            $('#photoImg').attr('src', event.target.result);
        }
        reader.readAsDataURL(photo);
    }
})