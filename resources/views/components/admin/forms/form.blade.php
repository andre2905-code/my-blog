<form {{ $attributes(["method" => "GET", "class" => "text-[16px]"]) }}>
	@if ($attributes->get('method', 'GET') !== 'GET')
		@csrf @method($attributes->get('method'))
	@endif

	{{ $slot }}
</form>
