// Hide .contact-social section on the navbar when 100vh has been scrolled
$(window).scroll(function() {
    const contactSect = $('#header-contact-social');
    const scroll = $(window).scrollTop();
    const screenHeight = $(window).height();

    if (scroll >= screenHeight) {
        contactSect.removeClass('d-lg-block')
    } else {
        contactSect.addClass('d-lg-block')
    }
});

$('#triple-bar').hover(() => {
    $('#dropdown-section').addClass('d-lg-block')
});

$('#header').mouseleave(() => {
    $('#dropdown-section').removeClass('d-lg-block')
});