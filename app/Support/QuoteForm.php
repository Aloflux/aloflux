<?php

namespace App\Support;

class QuoteForm
{
    /**
     * Project type recorded when a visitor opens the form without coming from a service or product link.
     */
    public const GENERAL = 'General enquiry';

    public const BUDGETS = [
        'Discovery Sprint ($1,500 to $3,000)',
        '$3,000 to $8,000',
        '$8,000 to $25,000',
        '$25,000 to $50,000',
        '$50,000 or above',
        'Monthly Retainer (ongoing)',
        'Not sure yet',
    ];

    /**
     * Project types a quote link may carry: every service and product, plus a general catch all.
     *
     * @return list<string>
     */
    public static function projectTypes(): array
    {
        $services = array_column(ServiceCatalog::all(), 'title');
        $products = array_column([...ProductCatalog::live(), ...ProductCatalog::upcoming()], 'name');

        return [...$services, ...$products, 'Other', self::GENERAL];
    }
}
