$(document).ready(function() {
    $('.searchable-select').select2({
        placeholder: 'Select a value.',
        width: 'resolve',
        dropdownAutoWidth: true,
    });

    $('.clearable-searchable-select').select2({
        placeholder: 'Select a value.',
        width: 'resolve',
        dropdownAutoWidth: true,
        allowClear: true,
    });
});