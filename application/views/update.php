<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="max-w-4xl mx-auto px-6 py-10">

  <div class="mb-8 text-center">
    <h1 class="font-display text-3xl md:text-4xl font-bold text-white mb-3">
      Perbarui <span class="text-ocean-300">Multimedia</span>
    </h1>
  </div>

  <?php if (validation_errors()): ?>
    <div class="mb-5 rounded-2xl border border-red-400/20 bg-red-500/10 px-5 py-4 text-sm text-red-200">
      <?= validation_errors(); ?>
    </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
    <div class="mb-5 rounded-2xl border border-red-400/20 bg-red-500/10 px-5 py-4 text-sm text-red-200">
      <?= $this->session->flashdata('error'); ?>
    </div>
  <?php endif; ?>


  <div class="glass rounded-3xl p-6 md:p-8 shadow-2xl">
    <form action="<?= site_url('welcome/update/' . $post->id); ?>" method="post" enctype="multipart/form-data" class="space-y-7">
      <div>
        <label for="name" class="block text-sm font-medium text-white/75 mb-2">
          Nama
        </label>
        <input
          type="text"
          name="name"
          id="name"
          value="<?= $post->name; ?>"
          placeholder="Masukkan nama"
          class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-white placeholder:text-white/30 outline-none focus:border-ocean-400 focus:ring-2 focus:ring-ocean-400/30 transition-all duration-300">
      </div>
      <div>
        <label for="description" class="block text-sm font-medium text-white/75 mb-2">
          Deskripsi
        </label>
        <textarea
          name="description"
          id="description"
          rows="5"
          placeholder="Masukkan deskripsi"
          class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-white placeholder:text-white/30 outline-none focus:border-ocean-400 focus:ring-2 focus:ring-ocean-400/30 transition-all duration-300 resize-none"><?= $post->description; ?></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-white/75 mb-3">
          Preview Gambar
        </label>

        <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-white/5">
          <img
            id="image"
            src="<?= site_url('upload/post/' . $post->filename); ?>"
            alt="<?= $post->name; ?>"
            class="w-full max-h-[420px] object-cover">
        </div>
      </div>

      <div>
        <label class="block text-sm font-medium text-white/75 mb-3">
          Ganti Gambar
        </label>

        <label
          for="file"
          class="group flex flex-col items-center justify-center w-full rounded-3xl border-2 border-dashed border-white/15 bg-white/5 px-6 py-10 text-center cursor-pointer hover:border-ocean-400 hover:bg-ocean-400/5 transition-all duration-300">
          <div class="w-16 h-16 rounded-full bg-ocean-500/10 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
            <svg class="w-8 h-8 text-ocean-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
              <path fill="currentColor" d="M17 9a2 2 0 1 1-4 0a2 2 0 0 1 4 0" />
              <path fill="currentColor" fill-rule="evenodd" d="M12 1.25C6.063 1.25 1.25 6.063 1.25 12S6.063 22.75 12 22.75S22.75 17.937 22.75 12S17.937 1.25 12 1.25m-.818 14.112l-4.29-4.29a2.3 2.3 0 0 0-3.14-.104l-1.001.894a9.25 9.25 0 1 1 16.858 5.4l-1.833-1.663a3 3 0 0 0-3.731-.225l-.299.21a2 2 0 0 1-2.564-.222" clip-rule="evenodd" />
            </svg>
          </div>
          <p class="text-white font-medium">
            Klik untuk upload gambar baru
          </p>
          <p class="text-white/40 text-sm mt-1">
            JPG, PNG, JPEG
          </p>
          <input
            name="image1"
            type="file"
            id="file"
            accept=".jpg,.jpeg,.png"
            class="hidden">
        </label>
        <p id="file-name" class="text-sm text-white/50 mt-3"></p>
      </div>

      <div class="pt-2">
        <button
          type="submit"
          class="w-full btn-primary rounded-2xl px-6 py-3 text-sm font-medium text-white inline-flex items-center justify-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
            viewBox="0 0 24 24">
            <path fill="currentColor"
              d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83l3.75 3.75z" />
          </svg>
          <span>Perbarui</span>
        </button>
      </div>

    </form>
  </div>
</section>

<script>
  const fileInput = document.getElementById('file');
  const fileName = document.getElementById('file-name');
  const preview = document.getElementById('image');

  fileInput.addEventListener('change', function() {

    if (this.files.length > 0) {

      fileName.textContent = "File dipilih: " + this.files[0].name;

      const reader = new FileReader();

      reader.onload = function(e) {
        preview.src = e.target.result;
      }

      reader.readAsDataURL(this.files[0]);

    } else {
      fileName.textContent = "";
    }
  });
</script>