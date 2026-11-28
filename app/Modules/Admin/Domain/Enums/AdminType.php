<?php

// Declare the namespace for the Admin domain enum.
namespace App\Modules\Admin\Domain\Enums;

/**
 * Defines the available types of administrators within the application.
 *
 * This backed enum uses string values to representsss
 * different administrative roles within the application.
 *
 * Available types:
 * - SUPER_ADMIN: Represents an administrator with elevated privileges.
 * - REGULAR_ADMIN: Represents a standard administrator.
 */
    enum AdminType: string
    {
        // Define the SUPER_ADMIN type with its corresponding string value.
        case SUPER_ADMIN = 'super_admin';

        // Define the REGULAR_ADMIN type with its corresponding string value.
        case REGULAR_ADMIN = 'regular_admin';


        /**
         * Determine whether the current admin type is SUPER_ADMIN.
         *
         * Uses strict comparison to check whether the current enum case
         * matches the SUPER_ADMIN case.
         *
         * @return bool True if the current type is SUPER_ADMIN; otherwise, false.
         */
        public function isSuperAdmin(): bool
        {
            // Return true when the current enum instance is SUPER_ADMIN.
            return $this === self::SUPER_ADMIN;
        }


        /**
         * Determine whether the current admin type is REGULAR_ADMIN.
         *
         * Uses strict comparison to check whether the current enum case
         * matches the REGULAR_ADMIN case.
         *
         * @return bool True if the current type is REGULAR_ADMIN; otherwise, false.
         */
        public function isRegularAdmin(): bool
        {
            // Return true when the current enum instance is REGULAR_ADMIN.
            return $this === self::REGULAR_ADMIN;
        }
    }
