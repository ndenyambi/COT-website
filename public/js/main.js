// Hide .contact-social section on the navbar when 100vh has been scrolled
$(window).scroll(function () {
    const contactSect = $('#header-contact-social');
    const scroll = $(window).scrollTop();
    const screenHeight = $(window).height();

    if (scroll >= screenHeight) {
        contactSect.removeClass('d-lg-block');
        $('#triple-bar').removeClass('d-lg-block');
    } else {
        contactSect.addClass('d-lg-block');
        $('#triple-bar').addClass('d-lg-block');
    }
});

$('#triple-bar').hover(() => {
    $('#dropdown-section').addClass('d-lg-block')
});

$('#header').mouseleave(() => {
    $('#dropdown-section').removeClass('d-lg-block')
});

$('#years').change(() => {
    $('#changeYear').submit();
});

$(document).ready(() => {
    setTimeout(() => {
        $(".alert-yoo").hide("fade");
    }, 5000);

    setTimeout(() => {
        $('#google-signin').hide(2000);
    }, 30000);
});

$('#contact-btn').click(() => {
    $('#contact-btn').html(
        `<div class="d-flex align-items-center justify-content-center">
            <div class="spinner-grow" role="status"></div>
            <div class="ms-2">Sending...</div>
        </div>`
    );
});

function changeDept() {
    $('#changeDeptForm').submit();
}