@props([
    'method' => 'get',
    'action' => '',
])

<form action="{{ $action }}" method="{{ $method=='put' || $method == 'delete' ? 'post' : $method }}" class="mx-auto
rounded shadow p-2 vstack gap-3"
      style="width: 400px;">
    @if($method == 'delete' || $method == 'put')
        @method($method)
    @endif

    @csrf
    {{ $slot }}
</form>