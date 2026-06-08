<div class="container-fluid">

    <div class="dashboard-card">

        <h4 class="mb-4">Edit Blog</h4>

        <form id="blogEditForm">

    <input type="hidden" name="id" value="<?= $blog->id; ?>">

    <div class="mb-3">
        <label class="form-label">Title</label>

        <input type="text"
               name="title"
               class="form-control"
               value="<?= $blog->title; ?>">

        <small class="text-danger" id="title_error"></small>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea name="description"
                  rows="6"
                  class="form-control"><?= $blog->description; ?></textarea>

        <small class="text-danger" id="description_error"></small>
    </div>

    <button type="submit" class="btn btn-primary">
        Update Blog
    </button>

</form>

    </div>

</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $("#blogEditForm").submit(function (e) {
        e.preventDefault();

        let id = $("input[name='id']").val();

        // reset errors
        $("input, textarea").removeClass("is-invalid");
        $("#title_error, #description_error").html("");

        $.ajax({
            url: "<?= base_url('index.php/blog/update_ajax/'); ?>" + id,
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (res) {

                if (res.status === "error") {

                    if (res.errors.title) {
                        $("input[name='title']").addClass("is-invalid");
                        $("#title_error").html(res.errors.title);
                    }

                    if (res.errors.description) {
                        $("textarea[name='description']").addClass("is-invalid");
                        $("#description_error").html(res.errors.description);
                    }

                } else {
                    window.location.href = res.redirect;
                }

            }
        });

    });

});
</script>