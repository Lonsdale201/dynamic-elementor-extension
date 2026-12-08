(function ($) {
    'use strict';

    var refreshTimer = null;
    var generation = 0;

    function refreshBatch($elements, current) {
        var items = $elements.map(function () {
            return { tag: $(this).data('tag'), settings: $(this).data('settings') };
        }).get();

        $.post(hw_cart_refresh.ajax_url, {
            action: 'hw_refresh_cart_values',
            nonce: hw_cart_refresh.nonce,
            items: items
        }, function (response) {
            if (current !== generation || !response.success || !Array.isArray(response.data)) {
                return;
            }
            $elements.each(function (index) {
                if (typeof response.data[index] === 'string') {
                    $(this).html(response.data[index]);
                }
            });
        });
    }

    function refreshCartDynamicTags() {
        var current = ++generation;
        if (refreshTimer) {
            clearTimeout(refreshTimer);
        }

        refreshTimer = setTimeout(function () {
            refreshTimer = null;

            var $elements = $('.hw-cart-dynamic');
            // Match the AJAX handler's per-request limit.
            for (var start = 0; start < $elements.length; start += 20) {
                refreshBatch($elements.slice(start, start + 20), current);
            }
        }, 300);
    }

    $(document.body).on(
        'added_to_cart removed_from_cart updated_cart_totals wc_fragments_refreshed wc-blocks_added_to_cart wc-blocks_removed_from_cart',
        refreshCartDynamicTags
    );

})(jQuery);
