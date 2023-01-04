const title2 = $('#book-publication');
const link = $('#book-publication-link');
const title2Message = $('#bp-message');
const linkMessage = $('#l-message');
const token2 = $('meta[name="csrf-token"]').attr('content');

async function createBookOrPublication() {

    if (!title2.val()) {
        title2.addClass('is-invalid');
        title2Message.text("The title is required.")
    }

    if (!link.val()) {
        link.addClass('is-invalid');
        linkMessage.text("The link is required.")
    }

    if (title2.val() && link.val()) {
        // Set loading spinner on button
        $('#book-publication-btn').html(
            `<div class="d-flex align-items-center justify-content-center">
            <div class="spinner-grow" role="status"></div>
            <div class="ms-2">Adding...</div>
        </div>`
        );

        // Send the AJAX request to store the comment


        try {
            const response = await fetch('/add-book-publication', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-token': token2,
                },
                body: JSON.stringify({
                    title: title2.val(),
                    link: link.val()
                })
            });

            await response.json();

            $('#book-publication-btn').html(
                `
                <i class="fas fa-pencil-alt"></i>
                <span>Add</span>
                `
            );

            title2.val('');
            link.val('');

        } catch (error) {
            $('#book-publication-btn').html(
                `
                <i class="fas fa-pencil-alt"></i>
                <span>Add</span>
                `
            );
            console.log(error);
            alert("An error occured! Please make sure the link field contains an http link.");
        }
    }
}

title2.change(() => {
    title2.removeClass('is-invalid');
    title2Message.text("")
})

link.change(() => {
    link.removeClass('is-invalid');
    linkMessage.text("")
})