<x-site.layout>
	<div class="">
		<section>
			<article>
				<div class="w-full h-64 md:h-96 relative">
					<x-site.image :$post size="cover" />
					<div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent flex items-end">
						<div class="container mx-auto px-4 py-8">
							<a href="{{ $post->category->slug }}">
								<div class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs transition-colors focus:outline-none focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent mb-4 font-normal bg-brown-100 hover:bg-brown-200 text-brown-800">
									{{ $post->category->title }}
								</div>
							</a>

							<h1 class="post-title text-3xl md:text-4xl lg:text-7xl font-bold text-white mb-2 font-serif">{{ $post->title }}</h1>

							<div class="flex items-center gap-4 text-white/80">
								<p class="flex items-center gap-4 text-white/80">{{ $post->created_at->translatedFormat('d \d\e F \d\e Y') }}</p>

								<button class="inline-flex items-center justify-center whitespace-nowrap rounded-md text-sm font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 hover:bg-accent h-10 px-4 py-2 gap-2 text-brown-600 hover:text-brown-700">
									<i class="ph-bold ph-heart text-lg"></i>
									<span>{{ $post->likes }}</span>
								</button>
							</div>
						</div>
					</div>
				</div>

				<div class="post-content container mx-auto px-4 py-8 text-brown-800">
					<!-- <x-site.page-heading>{{ $post->title }}</x-site.page-heading> -->
					<div class="space-y-4">{!! $post->content !!}</div>
				</div>
				<hr class="my-10" />
			</article>

			<section class="container max-w-2xl mx-60 py-8 px-4">
				<h2 class="text-2xl font-semibold mb-6 text-brown-700">Comentários ({{ count($comments) }})</h2>

				<div class="max-w-2xl rounded-lg border bg-card text-card-foreground shadow-sm mb-8">
					<div class="p-6">
						<h3 class="text-lg font-medium mb-4 text-brown-700">Deixe seu comentário</h3>

						<form class="space-y-4" action="{{ route('blog.comments.store', $post) }}" method="POST">
							@csrf
							<div class="space-y-4">
								<div>
									<label class="block text-lg font-medium text-brown-700 mb-1" for="title">Título *</label>
									<input id="title" type="text" name="title" value="{{ old('title') }}" class="flex h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm">
								</div>

								<div>
									<label class="block text-lg font-medium text-brown-700 mb-1" for="comment">Comentário *</label>
									<textarea required id="comment" name="comment" class="flex min-h-[80px] w-full rounded-md border border-input bg-background px-3 py-2 text-base ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50" rows="4" placeholder="Ecreva seu comentário"></textarea>
								</div>
							</div>

							<button class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-base font-medium ring-offset-background transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 h-10 px-4 py-2 bg-brown-700 hover:bg-brown-800 text-white">
								Enviar comentário
							</button>
						</form>
					</div>
				</div>

				<div class="space-y-6 max-w-2xl">
					@foreach ($comments as $comment)
						<x-site.comment :$comment />
					@endforeach
				</div>
			</section>
		</section>
	</div>
</x-layout>
