<?php

        // Business logic for the Admin entity, including validation and status management.

        /**
         * Represents the Admin domain entity within the application.
         *
         * Encapsulates admin-related business logic, including:
         * - Data validation and normalization.
         * - Domain invariant enforcement.
         * - Business rule enforcement.
         * - Admin status and lifecycle management.
         */

// Declare the namespace for the Admin domain entity.
namespace App\Modules\Admin\Domain\Entities;

// Import the AdminStatus enum to manage admin lifecycle states.
use App\Modules\Admin\Domain\Enums\AdminStatus;

// Import the AdminType enum to define admin roles or types.
use App\Modules\Admin\Domain\Enums\AdminType;

// Import DomainException to handle domain-level business rule violations.
use DomainException;

/**
 * Represents the Admin domain entity.
 *
 * Encapsulates admin-related business logic, including:
 * - Data validation and normalization.
 * - Domain invariant enforcement.
 * - Business rule enforcement.
 * - Admin status and lifecycle management.
 */
class Admin
{
    /**
     * Initialize a new Admin entity.
     *
     * Constructor Property Promotion is used to declare and initialize
     * the entity properties directly through constructor parameters.
     *
     * @param int|null $id          Unique identifier of the admin.
     * @param string   $name        Full name of the admin.
     * @param string   $email       Email address of the admin.
     * @param string|null $passwordHash Hashed password of the admin.
     * @param string|null $phone    Contact phone number.
     * @param string|null $address  Address of the admin.
     * @param string|null $username Username of the admin.
     * @param string|null $picture  Profile picture path.
     * @param string|null $bio      Biography of the admin.
     * @param AdminType $type       Type or role of the admin.
     * @param AdminStatus $status   Current status of the admin.
     *
     * @throws DomainException If any domain validation rule is violated.
     */
    public function __construct(
        private ?int $id,
        private string $name,
        private string $email,
        private ?string $passwordHash = null,
        private ?string $phone = null,
        private ?string $address = null,
        private ?string $username = null,
        private ?string $picture = null,
        private ?string $bio = null,
        private AdminType $type = AdminType::REGULAR_ADMIN,
        private AdminStatus $status = AdminStatus::PENDING
    ) {

        // Validate the admin ID to ensure it is positive when provided.
        $this->validateId();

        // Validate and normalize the admin's name.
        $this->validateName();

        // Convert the email address into its canonical form.
        $this->email = $this->canonicalizeEmail($this->email);

        // Validate the canonicalized email address.
        $this->validateEmail();

        // Validate the password hash when a value is provided.
        $this->validatePasswordHash();

        // Validate and normalize the phone number when provided.
        $this->validatePhone();

        // Validate the address when address validation is implemented.
        // $this->validateAddress();

        // Validate and normalize the username when provided.
        $this->validateUsername();

        // Validate and normalize the profile picture path when provided.
        $this->validatePicture();

        // Validate the biography when biography validation is implemented.
        // $this->validateBio();
    }


    /* =========================================================
       SEPARATE PRIVATE DOMAIN VALIDATION METHODS
       ========================================================= */


    /**
     * Validate the admin ID.
     *
     * Ensures that the ID is a positive integer when provided.
     * A null ID is allowed for a new admin that has not been persisted.
     *
     * @throws DomainException If the ID is zero or negative.
     */
    private function validateId(): void
    {
        // Check whether an ID exists and whether it is invalid.
        if ($this->id !== null && $this->id <= 0) {

            // Reject the invalid ID by throwing a domain exception.
            throw new DomainException(
                'ID must be a positive integer.'
            );
        }
    }


    /**
     * Validate and normalize the admin's name.
     *
     * Removes unnecessary whitespace and ensures that
     * the name is not empty.
     *
     * @throws DomainException If the name is empty.
     */
    private function validateName(): void
    {
        // Normalize the name by removing leading and trailing whitespace.
        $this->name = trim($this->name);

        // Check whether the normalized name is empty.
        if ($this->name === '') {

            // Reject the empty name by throwing a domain exception.
            throw new DomainException(
                'Name cannot be empty.'
            );
        }
    }


    /**
     * Convert an email address into its canonical form.
     *
     * Canonicalization is the process of converting different
     * representations of equivalent data into a standardized format.
     *
     * This method:
     * - Removes leading and trailing whitespace.
     * - Converts uppercase characters into lowercase.
     *
     * @param string $email Original email address.
     *
     * @return string Canonicalized email address.
     */
    private function canonicalizeEmail(string $email): string
    {
        // Remove leading and trailing whitespace from the email address.
        $email = trim($email);

        // Convert the email address into lowercase for consistent representation.
        $email = strtolower($email);

        // Return the canonicalized email address.
        return $email;
    }


    /**
     * Validate the admin's email address.
     *
     * Ensures that the email address is not empty
     * and follows a valid email format.
     *
     * @throws DomainException If the email address is invalid.
     */
    private function validateEmail(): void
    {
        // Check whether the email is empty or does not follow a valid email format.
        if (
            $this->email === '' ||
            filter_var($this->email, FILTER_VALIDATE_EMAIL) === false
        ) {

            // Reject the invalid email address.
            throw new DomainException(
                'A valid email address is required.'
            );
        }
    }


    /**
     * Validate the admin's password hash.
     *
     * Allows a null password hash when no password has been assigned.
     * However, an empty password hash is not permitted.
     *
     * @throws DomainException If the password hash is empty.
     */
    private function validatePasswordHash(): void
    {
        // If the password hash is null, skip further validation.
        if ($this->passwordHash === null) {
            return;
        }

        // Check whether the provided password hash contains only whitespace.
        if (trim($this->passwordHash) === '') {

            // Reject the empty password hash.
            throw new DomainException(
                'Password hash cannot be empty.'
            );
        }
    }


    /**
     * Validate and normalize the admin's phone number.
     *
     * Allows a null phone number when it is not provided.
     * If provided, the phone number must contain 7 to 15 digits
     * with an optional leading plus sign.
     *
     * @throws DomainException If the phone number is empty or invalid.
     */
    private function validatePhone(): void
    {
        // If the phone number is null, skip further validation.
        if ($this->phone === null) {
            return;
        }

        // Normalize the phone number by removing surrounding whitespace.
        $this->phone = trim($this->phone);

        // Check whether the provided phone number is empty.
        if ($this->phone === '') {

            // Reject an empty phone number when a value was provided.
            throw new DomainException(
                'Phone cannot be empty if provided.'
            );
        }

        // Validate the phone number using a regular expression.
        // ^        = Start of the string.
        // \+?      = Optional leading plus sign.
        // [0-9]    = Accept digits only.
        // {7,15}   = Require between 7 and 15 digits.
        // $        = End of the string.
        if (!preg_match('/^\+?[0-9]{7,15}$/', $this->phone)) {

            // Reject the phone number if it does not match the expected format.
            throw new DomainException(
                'Invalid phone number format.'
            );
        }
    }


    /**
     * Validate and normalize the admin's username.
     *
     * Allows a null username when it is not provided.
     * If provided, the username must not be empty.
     *
     * @throws DomainException If the username is empty.
     */
    private function validateUsername(): void
    {
        // If the username is null, skip further validation.
        if ($this->username === null) {
            return;
        }

        // Normalize the username by removing leading and trailing whitespace.
        $this->username = trim($this->username);

        // Check whether the normalized username is empty.
        if ($this->username === '') {

            // Reject an empty username when a value was provided.
            throw new DomainException(
                'Username cannot be empty if provided.'
            );
        }
    }


    /**
     * Validate and normalize the admin's profile picture path.
     *
     * Allows a null picture path when no picture is provided.
     * If provided, the picture path must not be empty.
     *
     * @throws DomainException If the picture path is empty.
     */
    private function validatePicture(): void
    {
        // If the picture path is null, skip further validation.
        if ($this->picture === null) {
            return;
        }

        // Normalize the picture path by removing surrounding whitespace.
        $this->picture = trim($this->picture);

        // Check whether the normalized picture path is empty.
        if ($this->picture === '') {

            // Reject an empty picture path when a value was provided.
            throw new DomainException(
                'Picture path cannot be empty if provided.'
            );
        }
    }


    /* =========================================================
       ADMIN STATUS AND LIFECYCLE MANAGEMENT
       ========================================================= */


    /**
     * Activate a pending admin.
     *
     * Only admins with PENDING status are allowed to become ACTIVE.
     *
     * @throws DomainException If the admin is not in PENDING status.
     */
    public function activate(): void
    {
        // Ensure that the current status is PENDING before activation.
        if ($this->status !== AdminStatus::PENDING) {

            // Reject activation if the admin is not pending.
            throw new DomainException(
                'Only pending admins can be activated.'
            );
        }

        // Change the admin's status from PENDING to ACTIVE.
        $this->status = AdminStatus::ACTIVE;
    }


    /**
     * Change the admin's current status.
     *
     * Checks whether the requested status transition
     * is permitted by the AdminStatus enum.
     *
     * @param AdminStatus $newStatus The requested new status.
     *
     * @throws DomainException If the status transition is not allowed.
     */
    public function changeStatus(AdminStatus $newStatus): void
    {
        // If the requested status is already the current status,
        // no state change is necessary.
        if ($this->status === $newStatus) {
            return;
        }

        // Check whether the current status allows the requested transition.
        if (!$this->status->canTransitionTo($newStatus)) {

            // Reject the transition if it violates the status rules.
            throw new DomainException(
                'Invalid admin status transition.'
            );
        }

        // Apply the new status after successful transition validation.
        $this->status = $newStatus;
    }


    /* =========================================================
       GETTER METHODS
       ========================================================= */


    /**
     * Retrieve the admin's unique identifier.
     *
     * @return int|null The admin ID or null if not yet persisted.
     */
    public function getId(): ?int
    {
        // Return the admin's ID.
        return $this->id;
    }


    /**
     * Retrieve the admin's name.
     *
     * @return string The admin's name.
     */
    public function getName(): string
    {
        // Return the admin's name.
        return $this->name;
    }


    /**
     * Retrieve the admin's email address.
     *
     * @return string The canonicalized email address.
     */
    public function getEmail(): string
    {
        // Return the admin's email address.
        return $this->email;
    }


    /* =========================================================
       EMAIL UPDATE OPERATION
       ========================================================= */


    /**
     * Change the admin's email address.
     *
     * Canonicalizes and validates the new email address
     * before updating the entity property.
     *
     * @param string $email The new email address.
     *
     * @throws DomainException If the new email address is invalid.
     */
    public function changeEmail(string $email): void
    {
        // Convert the new email address into its canonical form.
        $email = $this->canonicalizeEmail($email);

        // Validate the canonicalized email address.
        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {

            // Reject the new email address if its format is invalid.
            throw new DomainException(
                'A valid email address is required.'
            );
        }

        // Update the admin's email only after successful validation.
        $this->email = $email;
    }


    /**
     * Retrieve the admin's password hash.
     *
     * @return string|null The password hash or null if not assigned.
     */
    public function getPasswordHash(): ?string
    {
        // Return the admin's password hash.
        return $this->passwordHash;
    }


    /**
     * Retrieve the admin's phone number.
     *
     * @return string|null The admin's phone number.
     */
    public function getPhone(): ?string
    {
        // Return the admin's phone number.
        return $this->phone;
    }


    /**
     * Retrieve the admin's address.
     *
     * @return string|null The admin's address.
     */
    public function getAddress(): ?string
    {
        // Return the admin's address.
        return $this->address;
    }


    /**
     * Retrieve the admin's username.
     *
     * @return string|null The admin's username.
     */
    public function getUsername(): ?string
    {
        // Return the admin's username.
        return $this->username;
    }


    /**
     * Retrieve the admin's profile picture path.
     *
     * @return string|null The profile picture path.
     */
    public function getPicture(): ?string
    {
        // Return the admin's profile picture path.
        return $this->picture;
    }


    /**
     * Retrieve the admin's biography.
     *
     * @return string|null The admin's biography.
     */
    public function getBio(): ?string
    {
        // Return the admin's biography.
        return $this->bio;
    }


    /**
     * Retrieve the admin's type.
     *
     * @return AdminType The admin's type or role.
     */
    public function getType(): AdminType
    {
        // Return the admin's type.
        return $this->type;
    }


    /**
     * Retrieve the admin's current status.
     *
     * @return AdminStatus The current admin status.
     */
    public function getStatus(): AdminStatus
    {
        // Return the admin's current status.
        return $this->status;
    }
}