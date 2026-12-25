{{--
    The years of a job or a degree. The current one stands out.
    سنوات العمل أو الدراسة، والحالية منها تظهر بشكل مميز

    Used in / يُستخدم في: cv/show
--}}
@props(['of'])

<p @class(['period', 'period-current' => $of->isCurrent()]) @if ($of->isCurrent()) data-animate @endif>{{ $of->period() }}</p>
