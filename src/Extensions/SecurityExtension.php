<?php

declare(strict_types=1);

namespace NSWDPC\Waratah\Extensions;

use SilverStripe\Core\Extension;
use SilverStripe\Security\Authenticator as AuthenticatorInterface;

/**
 * Provides Security helpers, such as returning providers to help with linking
 * from a custom Security template
 * @author James
 * @extends \SilverStripe\Core\Extension<static>
 */
class SecurityExtension extends Extension
{

    /**
     * Returns whether a lost password handler is available
     */
    public function LostPasswordProvider(): bool
    {
        try {
            /** @var \SilverStripe\Security\Security $controller */
            $controller = $this->getOwner();
            $authenticators = $controller->getApplicableAuthenticators(AuthenticatorInterface::RESET_PASSWORD);
            return true;
        } catch (\Exception) {
            return false;
        }
    }

    /**
     * Returns whether a change password handler is available
     */
    public function ChangePasswordProvider(): bool
    {
        try {
            /** @var \SilverStripe\Security\Security $controller */
            $controller = $this->getOwner();
            $authenticators = $controller->getApplicableAuthenticators(AuthenticatorInterface::CHANGE_PASSWORD);
            return true;
        } catch (\Exception) {
            return false;
        }
    }

    /**
     * Optout of frontend analytics implementations in this controller
     */
    public function AnalyticsOptOut(): bool
    {
        return true;
    }

}
