<?php

namespace NSWDPC\Waratah\Models;

use DNADesign\Elemental\Models\ElementContent;
use NSWDPC\Waratah\Traits\DesignSystemComponent;
use SilverStripe\Forms\TextField;

/**
 * Implement NSWDS Show More component as a content block that can be placed in pages
 * @property ?string $SummaryText
 * @property ?string $ToggleSuffix
 */
class ElementalShowMore extends ElementContent
{
    use DesignSystemComponent;

    private static bool $inline_editable = true;

    private static string $table_name = 'ElementalShowMore';

    private static string $singular_name = 'Show more';

    private static string $plural_name = 'Show more';

    private static string $class_description = 'Create a show more component';

    private static string $icon = 'font-icon-nswds';

    private static array $db = [
        'SummaryText' => 'Varchar',
        'ToggleSuffix' => 'Varchar',
    ];

    #[\Override]
    public function getType()
    {
        return _t(static::class . '.BlockType', 'Show more');
    }

    #[\Override]
    public function getCMSFields()
    {
        $fields = parent::getCMSFields();

        $fields->insertBefore(
            'HTML',
            TextField::create(
                'SummaryText',
                _t(
                    'nswds.SHOW_MORE_SUMMARY_LABEL',
                    "Summary text to show before 'Show more' and 'Show less'"
                )
            )
        );
        $fields->insertAfter(
            'HTML',
            TextField::create(
                'ToggleSuffix',
                _t(
                    'nswds.SHOW_MORE_TOGGLE_SUFFIX_LABEL',
                    "Text to show after 'Show more' and 'Show less'"
                )
            )->setDescription(
                _t(
                    'nswds.SHOW_MORE_TOGGLE_SUFFIX_DESCRIPTION',
                    "By default this is only shown to screen readers, to give users context about the content that will be shown."
                )
            )
        );
        return $fields;
    }

}
