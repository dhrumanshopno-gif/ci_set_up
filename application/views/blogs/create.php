<div class="container-fluid">

    <div class="dashboard-card">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold">Create Blog</h4>
        </div>

        

      <form id="blogForm">

    <div class="mb-3">
        <label class="form-label">Title</label>

        <input type="text"
               name="title"
               class="form-control"
               placeholder="Enter blog title">

        <small class="text-danger" id="title_error"></small>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>

        <textarea name="description"
                  rows="6"
                  class="form-control"
                  placeholder="Enter blog description"></textarea>

        <small class="text-danger" id="description_error"></small>
    </div>

    <button type="submit" class="btn btn-primary">
        Save Blog
    </button>

</form>

    </div>

</div>

<!-- jQuery CDN (if not already included) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function () {

    $("#blogForm").submit(function (e) {
        e.preventDefault();

        // clear old errors
        $("#errorBox").addClass("d-none").html("");
        $("#title_error").html("");
        $("#description_error").html("");

        $.ajax({
            url: "<?= base_url('index.php/blogs/store'); ?>",
            type: "POST",
            data: $(this).serialize(),
            dataType: "json",
            success: function (res) {

                if (res.status === "error") {

                    // global error
                    if (res.message) {
                        $("#errorBox").removeClass("d-none").html(res.message);
                    }

                    // field errors
                    if (res.errors.title) {
                            $("input[name='title']").addClass("is-invalid");
                        $("#title_error").html(res.errors.title);
                    }

                    if (res.errors.description) {
                         $("textarea[name='description']").addClass("is-invalid");
                        $("#description_error").html(res.errors.description);
                    }

                } else {

                    // success redirect or message
                    window.location.href = res.redirect;

                }
            }
        });

    });

});
</script>