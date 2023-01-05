$('#admin-form').submit(() => {
    $('#login-btn').html(
        `<div class="d-flex align-items-center justify-content-center">
            <div class="spinner-grow" role="status"></div>
            <div class="ms-2">Loading...</div>
        </div>`
    );
});