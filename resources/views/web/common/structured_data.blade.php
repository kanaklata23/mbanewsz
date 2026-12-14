@php
    $schemaGraph = structured_data_graph();
@endphp
@if (!empty($schemaGraph['@graph']))
    <script type="application/ld+json">{!! json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif