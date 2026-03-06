<?php
declare(strict_types=1);

namespace KarenRumbie\ClearCart\Block\Cart;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\Data\Form\FormKey;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class ClearButton extends Template
{
    public function __construct(
        Context $context,
        private readonly CheckoutSession $checkoutSession,
        private readonly FormKey $formKey,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Get the URL for the clear cart controller action
     */
    public function getClearCartUrl(): string
    {
        return $this->getUrl('clearcart/cart/clear');
    }

    /**
     * Get form key for CSRF protection
     */
    public function getFormKey(): string
    {
        return $this->formKey->getFormKey();
    }

    /**
     * Only render if cart has items
     */
    public function hasCartItems(): bool
    {
        try {
            $quote = $this->checkoutSession->getQuote();
            return $quote && $quote->getItemsCount() > 0;
        } catch (\Exception $e) {
            return false;
        }
    }
}
