{{--
    One field of the contact form, with its label and its error message.
    خانة واحدة من نموذج التواصل، مع اسمها ورسالة الخطأ الخاصة بها

    Used in / يُستخدم في: components/contact
--}}
@props(['name', 'label', 'type' => 'text', 'optional' => false])

@php
    $id = "contact-{$name}";
    $invalid = $errors->has($name);
@endphp

<div @class(['field', 'field-invalid' => $invalid])>
    <label for="{{ $id }}">{{ $label }}@if ($optional) <span class="field-optional">({{ __('site.contact.optional') }})</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="6" @required(! $optional) @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif {{ $attributes }}>{{ old($name) }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" @required(! $optional) @if ($invalid) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif {{ $attributes }}>
    @endif
    @if ($invalid)
        <p class="field-error" id="{{ $id }}-error">{{ svg('heroicon-o-exclamation-circle', 'icon') }} {{ $errors->first($name) }}</p>
    @endif
</div>
