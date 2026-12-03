<?php

namespace NSWDPC\Waratah\Models\EditableFormField;

use SilverStripe\LinkField\Models\Link as CoreLink;
use SilverStripe\LinkField\Form\LinkField as CoreLinkField;
use SilverStripe\CMS\Controllers\ContentController;
use SilverStripe\Control\Controller;
use SilverStripe\Forms\LiteralField;
use SilverStripe\Forms\TextField;
use SilverStripe\UserForms\Model\EditableFormField\EditableLiteralField;

/**
 * Provide a callout field for use in user defined forms
 * This field is rendered via nswds/Callout template
 * @author James
 * @property ?string $IconCode
 * @property int $CoreLinkID
 * @method \SilverStripe\LinkField\Models\Link CoreLink()
 */
class EditableCalloutField extends EditableLiteralField
{
    private static string $singular_name = 'Callout (NSW Design System)';

    private static string $plural_name = 'Callouts (NSW Design System)';

    private static string $table_name = 'EditableCalloutField';

    /**
     * Mark as literal only
     *
     * @config
     */
    private static bool $literal = true;

    private static array $db = [
        'IconCode' => 'Varchar(64)'
    ];

    private static array $defaults = [
        'HideLabel' => 1,
        'HideFromReports' => 1
    ];

    private static array $has_one = [
        'CoreLink' => CoreLink::class
    ];

    private static array $owns = ['CoreLink'];

    private static array $cascade_deletes = [
        'CoreLink'
    ];

    private static array $cascade_duplicates = [
        'CoreLink'
    ];

    /**
     * @inheritdoc
     */
    #[\Override]
    public function showInReports()
    {
        return false;
    }

    /**
     * @inheritdoc
     */
    #[\Override]
    public function getCMSFields()
    {
        $fields = parent::getCMSFields();
        $fields->insertAfter(
            'Content',
            TextField::create(
                'IconCode',
                _t('nswds.ICON_CLASS', 'Material Design icon name')
            )->setDescription(
                _t(
                    'nswds.ICON_CLASS_DESCRIPTION',
                    'Find icons at {url}',
                    [
                        'url' => 'https://fonts.google.com/icons'
                    ]
                )
            )
        );

        $fields->removeByName(['CoreLink']);
        $fields->insertAfter(
            'IconCode',
            $this->getLinkField()
        );

        $fields->removeByName(['HideLabel','HideFromReports']);

        return $fields;
    }

    /**
     * Return the field used to render the link
     */
    protected function getLinkField(): CoreLinkField
    {
        return CoreLinkField::create('CoreLink', _t('nswds.LINK', 'Link'));
    }

    /**
     * Template method for getDerivedLink
     */
    public function DerivedLink(): ?CoreLink
    {
        return $this->getDerivedLink();
    }

    /**
     * Returns the link model
     */
    public function getDerivedLink(): ?CoreLink
    {
        return $this->CoreLink();
    }

    /**
     * BC method
     */
    public function getLink(): ?CoreLink
    {
        return $this->getDerivedLink();
    }

    /**
     * Hide the label
     * @inheritdoc
     */
    #[\Override]
    public function onBeforeWrite()
    {
        parent::onBeforeWrite();
        $this->HideLabel = 1;
        $this->HideFromReports = 1;
    }

    /**
     * @inheritdoc
     * Render this element into the nswds Callout include,
     * returned as a LiteralField
     */
    #[\Override]
    public function getFormField()
    {
        $content = "";
        if (Controller::curr() instanceof ContentController) {
            // only render if page rendering
            $content = $this->renderWith(self::class);
        }

        $field = LiteralField::create(
            "Callout-{$this->ID}]",
            $content
        );

        $this->doUpdateFormField($field);

        return $field;
    }

}
