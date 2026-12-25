# Free Shipping Progress Bar for Magento 2

A small, clean Magento 2 module that shows customers how close their cart is to
free shipping — a progress bar with a message like
*"Add ₹500.00 more to get FREE shipping!"* on the cart page.

Built by [Priyanshu Kumar](https://github.com/kpriyans), Magento 2 / Adobe Commerce developer.

## Features

- Progress bar on the cart page (`checkout/cart`), driven by cart subtotal
- Configurable free-shipping threshold per store view
- Configurable progress and success messages (`%1` = remaining amount)
- Enable/disable from admin, ACL-protected config section
- Widget included, so the bar can also be placed on CMS pages/blocks
- Service contract (`FreeShippingProgressInterface`) for reuse in custom code,
  headless/GraphQL layers, or themes
- Framework-independent `Calculator` with unit tests
- Accessible markup (`role="progressbar"`, `aria-live`)

> Note: this module only *displays* progress. Configure the actual free-shipping
> carrier / cart price rule in Magento to match your threshold.

## Screenshots

<!-- TODO: add real screenshots after installing on a demo store -->
| Cart below threshold | Free shipping unlocked |
| --- | --- |
| _Screenshot placeholder — `docs/images/cart-progress.png`_ | _Screenshot placeholder — `docs/images/cart-unlocked.png`_ |

## Requirements

- Magento Open Source / Adobe Commerce 2.4.x
- PHP 8.1+

## Installation

### Manual (app/code)

```bash
mkdir -p app/code/Priyanshu/FreeShippingProgress
# copy this repository's contents into that directory, then:
bin/magento module:enable Priyanshu_FreeShippingProgress
bin/magento setup:upgrade
bin/magento cache:flush
```

### Composer (once published to Packagist)

```bash
composer require priyanshu/module-free-shipping-progress
bin/magento module:enable Priyanshu_FreeShippingProgress
bin/magento setup:upgrade
bin/magento cache:flush
```

## Configuration

**Stores → Configuration → Priyanshu → Free Shipping Progress**

| Setting | Default | Description |
| --- | --- | --- |
| Enable | Yes | Show/hide the progress bar |
| Free Shipping Threshold | 999 | Cart subtotal (store currency) needed for free shipping |
| Progress Message | `Add %1 more to get FREE shipping!` | `%1` is replaced with the remaining amount |
| Success Message | `You have unlocked FREE shipping!` | Shown once the threshold is reached |

## Usage in custom code

```php
use Priyanshu\FreeShippingProgress\Api\FreeShippingProgressInterface;

class Example
{
    public function __construct(
        private readonly FreeShippingProgressInterface $progressService
    ) {
    }

    public function check(float $cartSubtotal): void
    {
        $progress = $this->progressService->getProgress($cartSubtotal);

        $progress->getRemainingAmount();   // e.g. 500.00
        $progress->getPercent();           // e.g. 49.95
        $progress->isThresholdReached();   // false
    }
}
```

### Place it anywhere with layout XML

```xml
<referenceContainer name="content">
    <block class="Magento\Framework\View\Element\Template"
           name="priyanshu.freeshipping.progress"
           template="Priyanshu_FreeShippingProgress::progress.phtml">
        <arguments>
            <argument name="view_model" xsi:type="object">
                Priyanshu\FreeShippingProgress\ViewModel\ProgressBar
            </argument>
        </arguments>
    </block>
</referenceContainer>
```

Or insert the **"Free Shipping Progress Bar"** widget from the admin
(Content → Widgets, or the WYSIWYG widget button).

## Tests

```bash
vendor/bin/phpunit --bootstrap vendor/autoload.php \
    app/code/Priyanshu/FreeShippingProgress/Test/Unit/Model/CalculatorTest.php
```

## Roadmap

- [ ] Minicart (Knockout) version that updates without page reload
- [ ] GraphQL field for headless storefronts
- [ ] Per-customer-group thresholds

## License

[MIT](LICENSE) © Priyanshu Kumar
