const title = $('#skill-title');
const percentage = $('#skill-percentage');
const titleMessage = $('#st-message');
const percentageMessage = $('#sp-message');
const token = $('meta[name="csrf-token"]').attr('content');

async function createSkill() {

    if (!title.val()) {
        title.addClass('is-invalid');
        titleMessage.text("The title is required.")
    }

    if (!percentage.val()) {
        percentage.addClass('is-invalid');
        percentageMessage.text("The percentage is required.")
    }

    if (title.val() && percentage.val()) {
        // Set loading spinner on button
        $('#skill-btn').html(
            `<div class="d-flex align-items-center justify-content-center">
            <div class="spinner-grow" role="status"></div>
            <div class="ms-2">Adding...</div>
        </div>`
        );

        // Send the AJAX request to store the comment


        try {
            const response = await fetch('/add-skill', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({
                    title: title.val(),
                    percentage: percentage.val()
                })
            });

            await response.json();

            $('#skill-btn').html(
                `
                <i class="fas fa-pencil-alt"></i>
                <span>Add</span>
                `
            );

            title.val('');
            percentage.val('');

        } catch (error) {
            $('#skill-btn').html(
                `
                <i class="fas fa-pencil-alt"></i>
                <span>Add</span>
                `
            );
            console.log(error)
            alert("An error occured! Please make sure the percentage field contains an integer.");
        }
    }
}

title.change(() => {
    title.removeClass('is-invalid');
    titleMessage.text("")
})

percentage.change(() => {
    percentage.removeClass('is-invalid');
    percentageMessage.text("")
})