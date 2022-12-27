function like(id, auth) {
    auth = (auth == undefined) ? false : true;
    const likeIcon = document.getElementById(`like-${id}`)
    const likeCount = document.getElementById(`like-count-${id}`)

    if (!auth) {
        // Open signin button
        $('#google-signin').show(2000);
        return setTimeout(() => {
            $('#google-signin').hide(2000);
        }, 5000);
    }


    let count = Number(likeCount.innerText);

    const prefix = likeIcon.getAttribute('data-prefix')
    if (prefix === 'fas') {
        likeIcon.setAttribute('data-prefix', 'far');
        count -= 1;
    } else {
        likeIcon.setAttribute('data-prefix', 'fas');
        count += 1;
    }

    likeCount.innerText = count;

    // Sending the AJAX request
    fetch(`/helper/like/${id}`).catch(err => console.log(err))
}

function openCommentModal(auth) {
    auth = (auth == undefined) ? false : true;
    if (!auth) {
        // Open signin button
        $('#google-signin').show(2000);
        return setTimeout(() => {
            $('#google-signin').hide(2000);
        }, 5000);
    } else {
        return $('#triggerModal').click();
    }
}

async function postComment(id) {
    const box = $('#commentBox');
    const error = $('#commentError');
    const close = $('#closeModal');
    const token = $('meta[name="csrf-token"]').attr('content');
    const commentSection = $('#comments');
    const commentCount = $('#count-my-comments');

    if (!box.val()) {
        box.addClass('is-invalid');
        error.text('Please write a comment in the box above.');
        return setTimeout(() => {
            box.removeClass('is-invalid');
            error.text('');
        }, 10000);
    } else {
        // Set loading spinner on button
        $('#modalBtn').html(
            `<div class="d-flex align-items-center justify-content-center">
                <div class="spinner-grow" role="status"></div>
                <div class="ms-2">Posting...</div>
            </div>`
        );

        // Send the AJAX request to store the comment


        try {
            const response = await fetch(`/helper/comment/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
                body: JSON.stringify({ comment: box.val() })
            });

            const data = await response.json();

            $('#modalBtn').text('post comment');
            close.click()
                // Putting the created comment at the top of the list.
            commentSection.prepend(
                `  
                    <div class="mb-3 comment">
                        <div class="d-flex">
                            <img src="${data.photo}">
                            <div class="ms-3">
                                <h4>${data.name}</h4>
                                <div class="ago"><small>${data.time}</small></div>
                                <p>${data.comment}</p>
                            </div>
                        </div>
                    </div>
                `
            );
            // Incrementing the comment count.
            commentCount.text(
                Number(commentCount.text()) + 1
            );

        } catch (error) {
            console.log(error)
        }
    }
}