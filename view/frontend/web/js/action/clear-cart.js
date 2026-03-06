define([
    'ko',
    'uiComponent',
    'Magento_Customer/js/customer-data',
    'jquery',
    'mage/translate',
    'Magento_Ui/js/modal/confirm'
], function (ko, Component, customerData, $, $t, confirm) {
    'use strict';

    return Component.extend({
        defaults: {
            clearCartUrl: '',
            formKey: ''
        },

        initialize: function () {
            this._super();
            this.isLoading = ko.observable(false);
            this.message = ko.observable('');
            return this;
        },

        clearCart: function () {
            var self = this;

            confirm({
                title: $t('Clear Shopping Cart'),
                content: $t('Are you sure you want to remove all items from your cart?'),
                actions: {
                    confirm: function () {
                        self._performClear();
                    }
                },
                buttons: [{
                    text: $t('Cancel'),
                    class: 'action-secondary action-dismiss',
                    click: function (event) {
                        this.closeModal(event);
                    }
                }, {
                    text: $t('Clear Cart'),
                    class: 'action-primary action-accept',
                    click: function (event) {
                        this.closeModal(event, true);
                    }
                }]
            });
        },

        _performClear: function () {
            var self = this;

            self.isLoading(true);
            self.message('');

            $.ajax({
                url: self.clearCartUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    form_key: $.mage.cookies.get('form_key')
                },
                success: function (response) {
                    if (response.success) {
                        customerData.invalidate(['cart']);
                        customerData.reload(['cart'], true);
                        self.message(response.message || $t('Clearing cart.'));
                        setTimeout(function () {
                            window.location.reload();
                            // Disable the browser's automatic scroll memory
                                if ('scrollRestoration' in history) {
                                    history.scrollRestoration = 'manual';
                                }

                                // Force the scroll to the top immediately upon loading
                                window.addEventListener('load', function() {
                                    window.scrollTo(0, 0);
                                });
                        }, 800);
                    } else {
                        self.message(response.message || $t('Could not clear cart. Please try again.'));
                        self.isLoading(false);
                    }
                },
                error: function () {
                    self.message($t('An error occurred. Please try again.'));
                    self.isLoading(false);
                }
            });
        }
    });
});