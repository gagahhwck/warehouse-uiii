@if (count($paginator->links) > 1)
    <ul class="pagination justify-content-center mt-3">
        @foreach ($paginator->links as $item)
            <li class="page-item @if(!$item->url) disabled @endif @if($item->active) active @endif">
                <a {!! $paginator->current_page != $item->label ? 'href="'. str_replace($paginator->path,url()->current(),$item->url) .'"' : '' !!}  class="page-link">{!! $item->label !!}</a>
            </li>
        @endforeach
    </ul>
@endif
