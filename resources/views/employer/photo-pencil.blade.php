<form method="post" enctype="multipart/form-data" action="{{ route('employer.photos.upload', $kind) }}"
      class="employer-photo-action" data-update-icon="photo_camera" data-update-message="Updating photo...">
    @csrf
    <label class="employer-photo-pencil" title="Edit {{ strtolower($label) }}">
        <span class="material-symbols-outlined" aria-hidden="true">edit</span>
        <input class="sr-only" type="file" name="photo" accept="image/jpeg,image/png" required
               aria-label="Edit {{ strtolower($label) }}" onchange="if (this.files.length) this.form.requestSubmit()">
    </label>
    <noscript><button class="employer-photo-save" type="submit" aria-label="Save {{ strtolower($label) }}">Save</button></noscript>
</form>
