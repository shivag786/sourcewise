{{--
    Shared list table.
    Pass: $items, $route ('services'), $columns (field => heading), $single ('service')
    Optional: $image (bool), $toggle (bool), $sortable (bool, default true)
--}}
@php
    $image = $image ?? false;
    $toggle = $toggle ?? false;
    $sortable = $sortable ?? true;
@endphp

@if ($items->isEmpty())
    <div class="empty">
        <x-admin.icon name="list" />
        <h3>No {{ \Illuminate\Support\Str::plural($single) }} yet</h3>
        <p>Anything you add here appears on the website.</p>
        <a class="btn" href="{{ route("admin.$route.create") }}"><x-admin.icon name="plus" />Add {{ $single }}</a>
    </div>
@else
    @if ($sortable)
        <p class="hint"><x-admin.icon name="drag" />Drag rows to change the order they appear on the website.</p>
    @endif
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                @if ($sortable)<th class="narrow"><span hidden>Order</span></th>@endif
                @if ($image)<th class="narrow">Image</th>@endif
                @foreach ($columns as $heading)<th>{{ $heading }}</th>@endforeach
                @if ($toggle)<th class="narrow">On website</th>@endif
                <th class="narrow"><span hidden>Actions</span></th>
            </tr>
            </thead>
            <tbody @if ($sortable) data-reorder="{{ route("admin.$route.reorder") }}" @endif>
            @foreach ($items as $item)
                <tr data-id="{{ $item->getKey() }}" @class(['is-hidden' => $toggle && ! $item->is_active])>
                    @if ($sortable)<td class="handle narrow" title="Drag to reorder"><x-admin.icon name="drag" /></td>@endif
                    @if ($image)
                        <td class="narrow"><img class="thumb" src="{{ asset(config('admin.image_folder') . '/' . $item->image) }}" alt=""></td>
                    @endif
                    @foreach ($columns as $field => $heading)
                        @php $value = $item->$field; @endphp
                        <td @class(['main-col' => $loop->first])>
                            @if (is_array($value))
                                <div class="chips">@foreach ($value as $v)<span class="chip">{{ $v }}</span>@endforeach</div>
                            @elseif (is_bool($value))
                                <span @class(['chip', 'accent' => $value])>{{ $value ? 'Yes' : 'No' }}</span>
                            @else
                                {{ \Illuminate\Support\Str::limit(strip_tags((string) $value), 70) }}
                            @endif
                        </td>
                    @endforeach
                    @if ($toggle)
                        <td class="narrow">
                            <form method="POST" action="{{ route("admin.$route.toggle", $item) }}">
                                @csrf @method('PATCH')
                                <button class="pill {{ $item->is_active ? 'on' : 'off' }}" title="Click to {{ $item->is_active ? 'hide' : 'show' }}">
                                    {{ $item->is_active ? 'Shown' : 'Hidden' }}
                                </button>
                            </form>
                        </td>
                    @endif
                    <td class="actions">
                        <a class="act" href="{{ route("admin.$route.edit", $item) }}" title="Edit" aria-label="Edit"><x-admin.icon name="edit" /></a>
                        <form method="POST" action="{{ route("admin.$route.destroy", $item) }}" data-confirm="Delete this {{ $single }}? This can’t be undone.">
                            @csrf @method('DELETE')
                            <button class="act del" title="Delete" aria-label="Delete"><x-admin.icon name="trash" /></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
