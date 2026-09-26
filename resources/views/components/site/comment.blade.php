@props(['comment'])

<div class="rounded-lg border bg-card text-card-foreground shadow-sm">
	<div class="p-6">
		<div class="flex justify-between items-start mb-3">
			<h4 class="font-medium text-brown-700">{{ $comment->user->name }}</h4>
			<span class="text-base text-brown-500">{{ $comment->created_at->translatedFormat('d \d\e F \d\e Y') }}</span>
		</div>

		<p class="text-brown-600 leading-relaxed text-lg">
			{{ $comment->content }}
		</p>
	</div>
</div>
