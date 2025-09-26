// Expose a reusable initializer so we can call this after Livewire DOM updates
window.initSearchableSelects = function(context) {
    var $ctx = context ? $(context) : $(document);

    $ctx.find('.searchable-select').each(function() {
        var $el = $(this);
        // Avoid double-initialization
        if ($el.hasClass('select2-hidden-accessible')) return;
        $el.select2({
            placeholder: 'Select a value.',
            width: 'resolve',
            dropdownAutoWidth: true,
        });
    });

    $ctx.find('.clearable-searchable-select').each(function() {
        var $el = $(this);
        if ($el.hasClass('select2-hidden-accessible')) return;
        $el.select2({
            placeholder: 'Select a value.',
            width: 'resolve',
            dropdownAutoWidth: true,
            allowClear: true,
        });
    });
};

// Initialize on initial page load
$(document).ready(function() {
    window.initSearchableSelects();
});

// Re-initialize after Livewire updates
document.addEventListener('livewire:load', function () {
    if (window.Livewire && typeof window.Livewire.hook === 'function') {
        window.Livewire.hook('message.processed', function(message, component) {
            window.initSearchableSelects();
        });
    }
});