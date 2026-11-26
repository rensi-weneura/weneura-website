<div class="content-wrapper">
  <div class="container-xxl flex-grow-1 container-p-y">

    <?php if (!empty($error)): ?>
      <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>

    <div class="card mb-6">
      <h5 class="card-header">Add Career</h5>
      <form class="card-body" method="POST" action="/admin/career/add">
        <?= csrf_field() ?>
        <div class="row g-6">

          <div class="col-md-6">
            <label class="form-label" for="title">Job Title</label>
            <span class="req">*</span>
            <input type="text" name="title" id="title" class="form-control"
                   value="<?= e((string) ($old['title'] ?? '')) ?>"
                   placeholder="e.g. Full Stack Developer" maxlength="255" required />
          </div>

          <div class="col-md-6">
            <label class="form-label" for="status">Status</label>
            <select name="status" id="status" class="form-select">
              <option value="1" <?= (string) ($old['status'] ?? '1') === '1' ? 'selected' : '' ?>>Active</option>
              <option value="0" <?= (string) ($old['status'] ?? '1') === '0' ? 'selected' : '' ?>>Inactive</option>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label" for="experience">Experience</label>
            <span class="req">*</span>
            <input type="text" name="experience" id="experience" class="form-control"
                   value="<?= e((string) ($old['experience'] ?? '')) ?>"
                   placeholder="e.g. 1-3 Years" maxlength="100" required />
          </div>

          <div class="col-md-4">
            <label class="form-label" for="no_of_openings">No. of Openings</label>
            <span class="req">*</span>
            <input type="number" name="no_of_openings" id="no_of_openings" class="form-control"
                   value="<?= e((string) ($old['no_of_openings'] ?? '1')) ?>"
                   min="1" required />
          </div>

          <div class="col-md-4">
            <label class="form-label" for="location">Location</label>
            <span class="req">*</span>
            <input type="text" name="location" id="location" class="form-control"
                   value="<?= e((string) ($old['location'] ?? '')) ?>"
                   placeholder="e.g. Rajkot, Gujarat" maxlength="255" required />
          </div>

          <div class="col-12">
            <label class="form-label" for="skill">Skills</label>
            <span class="req">*</span>
            <textarea name="skill" id="skill" class="form-control" rows="3" required
                      placeholder="e.g. React.js, Node.js, MySQL"><?= e((string) ($old['skill'] ?? '')) ?></textarea>
          </div>

          <div class="col-12">
            <label class="form-label" for="description">Description</label>
            <span class="req">*</span>
            <!-- No "required": CKEditor hides the textarea, so the browser can't validate it. Server validates. -->
            <textarea name="description" id="description" class="content"><?= e((string) ($old['description'] ?? '')) ?></textarea>
          </div>

        </div>

        <div class="pt-6">
          <button type="submit" class="btn btn-primary me-4">Submit</button>
          <a href="/admin/career" class="btn btn-label-secondary">Cancel</a>
        </div>
      </form>
    </div>

  </div>
</div>

<?php ob_start(); ?>

<script src="<?= asset('js/ckeditor-classic.bundle.js') ?>"></script>
<script>
  (function () {
    const initEditor = () => {
      const el = document.querySelector('.content');
      if (!el) return;

      ClassicEditor.create(el, {
        toolbar: [
          'undo', 'redo', '|',
          'heading', '|',
          'bold', 'italic', '|',
          'bulletedList', 'numberedList', 'outdent', 'indent'
        ]
      }).catch((err) => console.error('CKEditor init failed:', err));
    };

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initEditor);
    } else {
      initEditor();
    }
  })();
</script>
<?php $pageScripts = ob_get_clean(); ?>