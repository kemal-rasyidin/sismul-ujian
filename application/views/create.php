<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<section class="max-w-3xl mx-auto px-6 py-10">

  <div class="mb-8 text-center">
    <h1 class="font-display text-3xl md:text-4xl font-bold text-white mb-3">
      Tambah <span class="text-ocean-300">Multimedia</span>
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
    <form action="<?= site_url('welcome/create'); ?>" method="post" enctype="multipart/form-data" class="space-y-6">
      <div>
        <label for="name" class="block text-sm font-medium text-white/75 mb-2">
          Nama
        </label>

        <input
          type="text"
          name="name"
          id="name"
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
          class="w-full rounded-2xl border border-white/10 bg-white/5 px-5 py-3 text-white placeholder:text-white/30 outline-none focus:border-ocean-400 focus:ring-2 focus:ring-ocean-400/30 transition-all duration-300 resize-none"></textarea>
      </div>
      <div>
        <label class="block text-sm font-medium text-white/75 mb-3">
          Upload Gambar
        </label>
        <label
          for="image1"
          class="group flex flex-col items-center justify-center w-full rounded-3xl border-2 border-dashed border-white/15 bg-white/5 px-6 py-10 text-center cursor-pointer hover:border-ocean-400 hover:bg-ocean-400/5 transition-all duration-300">
          <div class="w-16 h-16 rounded-full bg-ocean-500/10 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform duration-300">
            <svg xmlns="http://www.w3.org/2000/svg"
              class="w-8 h-8 text-ocean-300"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor">
              <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="1.8"
                d="M7 16a4 4 0 01-.88-7.903A5 5 0 0115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
          </div>
          <p class="text-white font-medium">
            Klik untuk memilih file
          </p>
          <p class="text-white/40 text-sm mt-1">
            JPG, PNG, JPEG
          </p>
          <input
            type="file"
            id="image1"
            name="image1"
            accept=".jpg,.png,.jpeg"
            class="hidden">
        </label>
        <p id="file-name" class="text-sm text-white/50 mt-3"></p>
      </div>

      <div class="pt-2">
        <button
          type="submit"
          class="w-full btn-primary rounded-2xl px-6 py-3 text-sm font-medium text-white inline-flex items-center justify-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24">
            <path fill="currentColor" fill-rule="evenodd"
              d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2S2 6.477 2 12s4.477 10 10 10m.75-13a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25z"
              clip-rule="evenodd" />
          </svg>
          <span>Tambah</span>
        </button>
      </div>

    </form>
  </div>
</section>

<script>
  const fileInput = document.getElementById('image1');
  const fileName = document.getElementById('file-name');

  fileInput.addEventListener('change', function() {
    if (this.files.length > 0) {
      fileName.textContent = "File dipilih: " + this.files[0].name;
    } else {
      fileName.textContent = "";
    }
  });
</script>