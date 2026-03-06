<?php
declare(strict_types=1);

namespace KarenRumbie\ClearCart\Controller\Cart;

use Magento\Checkout\Model\Session as CheckoutSession;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Framework\Data\Form\FormKey\Validator as FormKeyValidator;
use Magento\Quote\Api\CartRepositoryInterface;
use Psr\Log\LoggerInterface;

class Clear implements HttpPostActionInterface
{
    public function __construct(
        private readonly CheckoutSession $checkoutSession,
        private readonly CartRepositoryInterface $cartRepository,
        private readonly JsonFactory $resultJsonFactory,
        private readonly FormKeyValidator $formKeyValidator,
        private readonly RequestInterface $request,
        private readonly LoggerInterface $logger
    ) {}

    public function execute()
    {
        $result = $this->resultJsonFactory->create();

        // CSRF form key validation
        if (!$this->formKeyValidator->validate($this->request)) {
            return $result->setData([
                'success' => false,
                'message' => __('Invalid form key. Please refresh the page and try again.')
            ]);
        }

        try {
            $quote = $this->checkoutSession->getQuote();

            if (!$quote || !$quote->getId()) {
                return $result->setData([
                    'success' => true,
                    'message' => __('Cart is already empty.')
                ]);
            }

            // Remove all items from the quote
            foreach ($quote->getAllVisibleItems() as $item) {
                $quote->removeItem($item->getId());
            }

            $quote->collectTotals();
            $this->cartRepository->save($quote);

            // Force checkout session to reload the quote
            $this->checkoutSession->setQuoteId(null);
            $this->checkoutSession->clearQuote();

            return $result->setData([
                'success' => true,
                'message' => __('Your cart has been cleared.')
            ]);

        } catch (\Exception $e) {
            $this->logger->critical('ClearCart error: ' . $e->getMessage(), ['exception' => $e]);

            return $result->setData([
                'success' => false,
                'message' => __('An error occurred while clearing your cart. Please try again.')
            ]);
        }
    }
}
