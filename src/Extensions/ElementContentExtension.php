<?php

namespace NSWDPC\Waratah\Extensions;

use DNADesign\Elemental\Models\ElementContent;
use SilverStripe\Core\Extension;
use SilverStripe\Forms\FieldList;
use SilverStripe\AssetAdmin\Forms\UploadField;
use SilverStripe\Assets\Image;
use SilverStripe\LinkField\Models\Link as CoreLink;
use SilverStripe\LinkField\Form\LinkField as CoreLinkField;
use NSWDPC\Elemental\Models\DecoratedContent\ElementDecoratedContent;
use NSWDPC\Elemental\Models\FeaturedVideo\ElementFeaturedVideo;

/**
 * Provides a "Content Image" and "Content Link" field for ElementContent
 * @author Mark Taylor
 * @author James Ellis
 * @property int $ContentImageID
 * @method \SilverStripe\Assets\Image ContentImage()
 * @extends \SilverStripe\Core\Extension<(\DNADesign\Elemental\Models\ElementContent & static)>
 * @property int $CoreContentLinkID
 * @method \SilverStripe\LinkField\Models\Link CoreContentLink()
 */
class ElementContentExtension extends Extension
{
    private static array $has_one = [
        'ContentImage' => Image::class,//avoid collision with ElementDecoratedContent
        'CoreContentLink' => CoreLink::class
    ];

    private static array $allowed_file_types = ['jpg', 'jpeg', 'gif', 'png', 'webp'];

    private static array $owns = ['ContentImage', 'CoreContentLink'];

    private static array $cascade_deletes = [
        'CoreContentLink'
    ];

    private static array $cascade_duplicates = [
        'CoreContentLink'
    ];

    private static bool $inline_editable = false;

    public function getAllowedFileTypes(): array
    {
        $types = $this->getOwner()->config()->get('allowed_file_types');
        if (empty($types) || !is_array($types)) {
            $types = ['jpg', 'jpeg', 'gif', 'png', 'webp'];
        }

        return array_unique($types);
    }

    /**
     * These fields can only be applied to ElementContent directly, not subclasses
     * If the current owner is ignored, remove the fields and return true
     */
    public function handleIgnoredOwner(FieldList $fields): bool
    {
        $classes = [
            ElementDecoratedContent::class,
            ElementFeaturedVideo::class
        ];
        $ignored_subclasses = $this->getOwner()->config()->get('ignored_subclasses');
        if (is_array($ignored_subclasses)) {
            $classes = array_merge($classes, $ignored_subclasses);
        }

        if (in_array($this->getOwner()::class, $classes)) {
            $fields->removeByName([
                'CoreContentLink',
                'ContentImageID','ContentImage'
            ]);
            return true;
        }

        return false;
    }

    /**
     * Apply image and link fields to the Settings tab
     */
    public function updateCMSFields(FieldList $fields)
    {

        if ($this->getOwner()->handleIgnoredOwner($fields)) {
            return;
        }

        $fields->addFieldToTab(
            'Root.Image',
            UploadField::create(
                'ContentImage',
                _t('nswds.IMAGE', 'Image')
            )
                ->setAllowedExtensions($this->getOwner()->getAllowedFileTypes())
                ->setIsMultiUpload(false)
                ->setDescription(
                    _t(
                        'nswds.ALLOWED_FILE_TYPES',
                        'Allowed file types: {types}',
                        [
                            'types' => implode(",", $this->getOwner()->getAllowedFileTypes())
                        ]
                    )
                )
        );

        $fields->removeByName(['CoreContentLink']);
        $fields->addFieldToTab(
            'Root.Link',
            $this->getLinkField()
        );
    }

    /**
     * Return the field used to render the link
     */
    protected function getLinkField(): CoreLinkField
    {
        return CoreLinkField::create('CoreContentLink', _t('nswds.LINK', 'Link'));
    }

    /**
     * Template method for getDerivedContentLink
     */
    public function DerivedContentLink(): ?CoreLink
    {
        return $this->getDerivedContentLink();
    }

    /**
     * Return the link model
     */
    public function getDerivedContentLink(): ?CoreLink
    {
        return $this->getOwner()->CoreContentLink();
    }

    /**
     * BC method
     */
    public function getContentLink(): ?CoreLink
    {
        return $this->getDerivedContentLink();
    }

}
