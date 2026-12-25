{{--
    The small code window beside the portrait. Its facts come from the rest of the page. Decoration, so screen readers skip it.
    نافذة الكود الصغيرة بجانب الصورة، ومعلوماتها من محتوى الموقع، وهي للزينة فقط

    Used in / يُستخدم في: cv/show
--}}
@props(['settings', 'technologies', 'experiences'])

@php
    $calls = array_filter([
        'name' => $settings->getTranslation('name', 'en'),
        'from' => $settings->getTranslation('location', 'en'),
        'uses' => $technologies->take(3)->pluck('name')->all(),
        'since' => $experiences->min('start_year'),
    ]);
@endphp

@if ($calls)
    <div class="editor" dir="ltr" lang="en" aria-hidden="true">
        <p class="editor-bar"><span>Engineer.php</span></p>
        <ol class="editor-code">
            <li><span class="code-variable">$engineer</span> = <span class="code-class">Engineer</span>::<span class="code-method">make</span>()</li>
            @foreach ($calls as $method => $value)
                <li>    -&gt;<span class="code-method">{{ $method }}</span>(@if (is_int($value))<span class="code-number">{{ $value }}</span>@elseif (is_array($value))[@foreach ($value as $item)<span class="code-string">'{{ $item }}'</span>{{ $loop->last ? '' : ', ' }}@endforeach]@else<span class="code-string">'{{ $value }}'</span>@endif){{ $loop->last ? ';' : '' }}</li>
            @endforeach
        </ol>
    </div>
@endif
