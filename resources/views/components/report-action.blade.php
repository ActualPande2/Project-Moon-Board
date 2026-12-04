@props(['reportableType', 'reportableId', 'label'])

<button
    type="button"
    data-report-open
    data-reportable-type="{{ $reportableType }}"
    data-reportable-id="{{ $reportableId }}"
    data-report-label="{{ $label }}"
>Report {{ $label }}</button>
