@props(['status'])
<span class="status status-{{ $status->value }}">{{ $status->label() }}</span>
