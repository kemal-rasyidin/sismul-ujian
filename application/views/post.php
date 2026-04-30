<section class="max-w-5xl mx-auto px-6 py-10">

	<div class="flex items-center justify-between mb-8">
		<a href="<?= site_url('/'); ?>"
			class="inline-flex items-center gap-2 text-sm text-white/60 hover:text-white transition-colors duration-300">

			<svg xmlns="http://www.w3.org/2000/svg"
				class="w-4 h-4"
				fill="none"
				viewBox="0 0 24 24"
				stroke="currentColor">
				<path stroke-linecap="round"
					stroke-linejoin="round"
					stroke-width="2"
					d="M15 19l-7-7 7-7" />
			</svg>

			Kembali
		</a>

		<div class="flex items-center gap-3">

			<a href="<?= site_url('welcome/delete/' . $post->id); ?>"
				id="deleteButton"
				class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-red-500/10 border border-red-400/20 text-red-300 hover:bg-red-500/20 transition-all duration-300 text-sm font-medium">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
					viewBox="0 0 24 24">
					<g fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5">
						<path d="M20.5 6h-17m15.333 2.5l-.46 6.9c-.177 2.654-.265 3.981-1.13 4.79s-2.195.81-4.856.81h-.774c-2.66 0-3.99 0-4.856-.81c-.865-.809-.953-2.136-1.13-4.79l-.46-6.9" />
						<path d="M9.17 4a3.001 3.001 0 0 1 5.66 0" opacity="0.5" />
					</g>
				</svg>
				<span>Hapus</span>
			</a>

			<a href="<?= site_url('welcome/update/' . $post->id); ?>"
				class="inline-flex items-center gap-2 btn-primary px-5 py-2.5 rounded-xl text-sm font-medium text-white">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
					viewBox="0 0 24 24">
					<path fill="currentColor"
						d="M3 17.25V21h3.75L17.81 9.94l-3.75-3.75zM20.71 7.04a1.003 1.003 0 0 0 0-1.42l-2.34-2.34a1.003 1.003 0 0 0-1.42 0l-1.83 1.83l3.75 3.75z" />
				</svg>
				<span>Perbarui</span>
			</a>

		</div>
	</div>

	<div class="glass rounded-[2rem] overflow-hidden shadow-2xl animate-fade-in">
		<div class="relative overflow-hidden">
			<img
				src="<?= site_url('upload/post/' . $post->filename); ?>"
				alt="<?= $post->name; ?>"
				class="w-full h-[280px] md:h-[500px] object-cover">

			<div class="absolute inset-0 bg-gradient-to-t from-[#011523] via-transparent to-transparent"></div>
			<div class="absolute bottom-0 left-0 w-full p-6 md:p-10">
				<div class="inline-flex items-center px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/10 text-xs uppercase tracking-widest text-ocean-200 mb-4">
					Multimedia
				</div>

				<h1 class="font-display text-3xl md:text-5xl font-bold text-white leading-tight max-w-3xl">
					<?= $post->name; ?>
				</h1>
			</div>
		</div>

		<div class="p-6 md:p-10">
			<div class="max-w-3xl">
				<h2 class="text-white text-lg font-semibold mb-4">
					Deskripsi
				</h2>

				<p class="text-white/70 leading-relaxed text-base md:text-lg whitespace-pre-line">
					<?= $post->description; ?>
				</p>
			</div>
		</div>

	</div>
</section>

<script>
	document.getElementById('deleteButton').addEventListener('click', function(event) {

		const confirmation = confirm('Apakah Anda yakin ingin menghapus data ini?');

		if (!confirmation) {
			event.preventDefault();
		}
	});
</script>