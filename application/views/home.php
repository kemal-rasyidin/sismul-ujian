<?php
echo $this->session->flashdata('error');
?>

<section class="max-w-6xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <div>
            <h1 class="font-display text-3xl md:text-4xl font-bold text-white">
                Daftar <span class="text-ocean-300">Multimedia</span>
            </h1>
        </div>

        <a href="<?= site_url('welcome/deleteAll/'); ?>"
            id="deleteLink"
            class="inline-flex items-center gap-2 justify-center px-5 py-3 rounded-xl bg-red-500/90 hover:bg-red-500 transition-all duration-300 shadow-lg shadow-red-500/20 text-sm font-medium text-white">

            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <path fill="currentColor" d="M3 6.386c0-.484.345-.877.771-.877h2.665c.529-.016.996-.399 1.176-.965l.03-.1l.115-.391c.07-.24.131-.45.217-.637c.338-.739.964-1.252 1.687-1.383c.184-.033.378-.033.6-.033h3.478c.223 0 .417 0 .6.033c.723.131 1.35.644 1.687 1.383c.086.187.147.396.218.637l.114.391l.03.1c.18.566.74.95 1.27.965h2.57c.427 0 .772.393.772.877s-.345.877-.771.877H3.77c-.425 0-.77-.393-.77-.877" />
                <path fill="currentColor" fill-rule="evenodd" d="M11.596 22h.808c2.783 0 4.174 0 5.08-.886c.904-.886.996-2.339 1.181-5.245l.267-4.188c.1-1.577.15-2.366-.303-2.865c-.454-.5-1.22-.5-2.753-.5H8.124c-1.533 0-2.3 0-2.753.5s-.404 1.288-.303 2.865l.267 4.188c.185 2.906.277 4.36 1.182 5.245c.905.886 2.296.886 5.079.886m-1.35-9.811c-.04-.434-.408-.75-.82-.707c-.413.043-.713.43-.672.864l.5 5.263c.04.434.408.75.82.707c.413-.043.713-.43.672-.864zm4.329-.707c.412.043.713.43.671.864l-.5 5.263c-.04.434-.409.75-.82.707c-.413-.043-.713-.43-.672-.864l.5-5.263c.04-.434.409-.75.82-.707" clip-rule="evenodd" />
            </svg>

            <span>Hapus Semua</span>
        </a>
    </div>

    <?php if (!empty($home_post)): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

            <?php foreach ($home_post as $index => $data): ?>
                <div
                    class="glass rounded-3xl overflow-hidden card-hover animate-slide-up"
                    data-delay="<?= ($index % 5) + 1 ?>">

                    <div class="relative h-56 overflow-hidden">
                        <img
                            src="<?= site_url('/upload/post/' . $data['filename']); ?>"
                            alt="<?= $data['name']; ?>"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">

                        <div class="absolute inset-0 bg-gradient-to-t from-[#011523] via-transparent to-transparent"></div>
                    </div>

                    <div class="p-6">
                        <h2 class="font-display text-xl font-bold text-white mb-2 line-clamp-1">
                            <?= $data['name']; ?>
                        </h2>

                        <p class="text-sm text-white/65 leading-relaxed mb-5 line-clamp-3">
                            <?= $data['description']; ?>
                        </p>

                        <div class="flex items-center justify-between">
                            <span class="text-xs text-ocean-300 uppercase tracking-wider">
                                Multimedia
                            </span>

                            <a
                                href="<?= site_url('welcome/index/' . $data['id']); ?>"
                                class="btn-primary px-4 py-2 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                    <path fill="currentColor" d="M9.75 12a2.25 2.25 0 1 1 4.5 0a2.25 2.25 0 0 1-4.5 0" />
                                    <path fill="currentColor" fill-rule="evenodd" d="M2 12c0 1.64.425 2.191 1.275 3.296C4.972 17.5 7.818 20 12 20s7.028-2.5 8.725-4.704C21.575 14.192 22 13.639 22 12c0-1.64-.425-2.191-1.275-3.296C19.028 6.5 16.182 4 12 4S4.972 6.5 3.275 8.704C2.425 9.81 2 10.361 2 12m10-3.75a3.75 3.75 0 1 0 0 7.5a3.75 3.75 0 0 0 0-7.5" clip-rule="evenodd" />
                                </svg>
                                Lihat
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="glass rounded-3xl p-12 text-center">
            <div class="w-20 h-20 mx-auto rounded-full bg-white/5 flex items-center justify-center mb-6 animate-float">
                <svg class="w-10 h-10 text-ocean-300" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path fill="currentColor" d="M17 9a2 2 0 1 1-4 0a2 2 0 0 1 4 0" />
                    <path fill="currentColor" fill-rule="evenodd" d="M12 1.25C6.063 1.25 1.25 6.063 1.25 12S6.063 22.75 12 22.75S22.75 17.937 22.75 12S17.937 1.25 12 1.25m-.818 14.112l-4.29-4.29a2.3 2.3 0 0 0-3.14-.104l-1.001.894a9.25 9.25 0 1 1 16.858 5.4l-1.833-1.663a3 3 0 0 0-3.731-.225l-.299.21a2 2 0 0 1-2.564-.222" clip-rule="evenodd" />
                </svg>
            </div>

            <h2 class="font-display text-2xl font-bold text-white mb-3">
                Belum Ada Data
            </h2>

            <p class="text-white/55 max-w-md mx-auto mb-6">
                Data multimedia masih kosong. Tambahkan konten baru untuk mulai mengelola sistem multimedia.
            </p>

            <div class="flex items-center gap-2 justify-center">
                <a href="<?= site_url('welcome/create'); ?>"
                    class="btn-primary px-6 py-3 rounded-xl text-sm font-medium text-white inline-flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M12 22c5.523 0 10-4.477 10-10S17.523 2 12 2S2 6.477 2 12s4.477 10 10 10m.75-13a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V15a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>Buat Baru</span>
                </a>
            </div>
            
        </div>

    <?php endif; ?>

</section>

<script>
    document.getElementById("deleteLink")?.addEventListener("click", function(event) {
        const confirmation = confirm('Apakah ingin dihapus semua?');

        if (!confirmation) {
            event.preventDefault();
        }
    });
</script>