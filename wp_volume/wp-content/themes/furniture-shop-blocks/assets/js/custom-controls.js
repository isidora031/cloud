(function(api) {

    api.sectionConstructor['furniture-shop-blocks-upsell'] = api.Section.extend({
        attachEvents: function() {},
        isContextuallyActive: function() {
            return true;
        }
    });
})(wp.customize);