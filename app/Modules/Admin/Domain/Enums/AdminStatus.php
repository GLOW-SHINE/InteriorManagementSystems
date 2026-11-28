<?php

namespace App\Modules\Admin\Domain\Enums;

/**
 * Represents the lifecycle status of an Admin entity within the application.
 *
 * This string-backed enum defines the possible states an admin
 * account can have within the application.
 *
 * It also provides helper methods to check the current status
 * and determine whether a transition to another status is allowed.
 *
 * @package App\Modules\Admin\Domain\Enums
 */
enum AdminStatus: string
{
    /**
     * Indicates that the admin account is active.
     *
     * An active admin account is enabled within the system.
     */
    case ACTIVE = 'active';

    /**
     * Indicates that the admin account is inactive.
     *
     * An inactive admin account is disabled but may be activated again.
     */
    case INACTIVE = 'inactive';

    /**
     * Indicates that the admin account is awaiting approval or activation.
     *
     * A pending admin account has not yet completed the required
     * activation or approval process.
     */
    case PENDING = 'pending';

    /**
     * Check whether the current admin status is ACTIVE.
     *
     * Uses strict identity comparison to ensure that the current
     * enum instance matches the ACTIVE case.
     *
     * @return bool True if the current status is ACTIVE; otherwise, false.
     */
    public function isActive(): bool
    {
        return $this === self::ACTIVE;
    }

    /**
     * Check whether the current admin status is INACTIVE.
     *
     * Uses strict identity comparison to ensure that the current
     * enum instance matches the INACTIVE case.
     *
     * @return bool True if the current status is INACTIVE; otherwise, false.
     */
    public function isInactive(): bool
    {
        return $this === self::INACTIVE;
    }

    /**
     * Check whether the current admin status is PENDING.
     *
     * Uses strict identity comparison to ensure that the current
     * enum instance matches the PENDING case.
     *
     * @return bool True if the current status is PENDING; otherwise, false.
     */
    public function isPending(): bool
    {
        return $this === self::PENDING;
    }

    /**
     * Determine whether the admin can transition to the requested status.
     *
     * Defines the allowed lifecycle transitions for an admin account:
     *
     * - PENDING  -> ACTIVE or INACTIVE
     * - ACTIVE   -> INACTIVE
     * - INACTIVE -> ACTIVE
     *
     * Any transition not explicitly permitted by these rules is rejected.
     *
     * This method only checks whether a transition is allowed.
     * It does not modify the current admin status.
     *
     * @param self $newStatus The target status to validate.
     *
     * @return bool True if the transition is allowed; otherwise, false.
     */
    public function canTransitionTo(self $newStatus): bool
    {
        return match ($this) {

            // A pending admin can be activated or marked as inactive.
            self::PENDING => in_array($newStatus, [
                self::ACTIVE,
                self::INACTIVE,
            ], true),

            // An active admin can only transition to inactive.
            self::ACTIVE => $newStatus === self::INACTIVE,

            // An inactive admin can only transition back to active.
            self::INACTIVE => $newStatus === self::ACTIVE,
        };
    }
}
