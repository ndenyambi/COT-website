<!-- Button trigger modal -->
<button type="button" id="triggerModal" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal"></button>


<!-- Modal -->
<div class="modal" tabindex="-1" id="modal" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <textarea id="commentBox" placeholder="Write your comment here" cols="30" rows="5" class="form-control"></textarea>
                <div class="invalid-feedback" id="commentError"></div>
            </div>
            <div class="modal-footer">
                <button type="button" id="closeModal" data-bs-toggle="tooltip"
                    title="Click this button to close this modal" class="btn btn-dark"
                    data-bs-dismiss="modal">Close</button>
                <button type="button" onclick="postComment({{ $id }})" data-bs-toggle="tooltip"
                    title="Click this button to add a comment" class="btn btn-cot" id="modalBtn">{{ $mainBtnText }}
                </button>
            </div>
        </div>
    </div>
</div>
