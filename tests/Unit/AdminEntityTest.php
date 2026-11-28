<?php

// Declare the namespace for unit tests.
namespace Tests\Unit;

// Import the Admin domain entity being tested.
use App\Modules\Admin\Domain\Entities\Admin;

// Import the AdminStatus enum for testing admin status values and transitions.
use App\Modules\Admin\Domain\Enums\AdminStatus;

// Import the AdminType enum for testing admin type values.
use App\Modules\Admin\Domain\Enums\AdminType;

// Import DomainException to verify domain validation failures.
use DomainException;

// Import PHPUnit's Test attribute to identify test methods.
use PHPUnit\Framework\Attributes\Test;

// Import Laravel's base test case.
use Tests\TestCase;

/**
 * Unit tests for the Admin domain entity.
 *
 * These tests verify:
 * - Admin entity creation.
 * - Default and optional property values.
 * - Domain validation rules.
 * - Data integrity.
 * - Admin status management.
 * - Valid and invalid status transitions.
 */
class AdminEntityTest extends TestCase
{
    /**
     * Create an Admin entity with valid test data.
     *
     * This helper method provides a reusable Admin instance
     * for multiple test cases.
     *
     * @return Admin A valid Admin domain entity.
     */
    private function createAdmin(): Admin
    {
        // Create and return an Admin entity using valid property values.
        return new Admin(
            id: 1,
            name: 'Palash',
            email: 'palash@example.com',
            passwordHash: 'hashed-password',
            phone: '+919876543210',
            address: 'Howrah',
            username: 'palash',
            picture: 'profiles/palash.jpg',
            bio: 'Software Developer',
            status: AdminStatus::ACTIVE
        );
    }


    /* =========================================================
       ADMIN ENTITY CREATION TESTS
       ========================================================= */


    /**
     * Verify that an Admin entity can be created with valid data.
     *
     * @return void
     */
    #[Test]
    public function it_can_create_admin_with_valid_data(): void
    {
        // Create an Admin entity using the reusable helper method.
        $admin = $this->createAdmin();

        // Verify that the returned object is an instance of Admin.
        $this->assertInstanceOf(Admin::class, $admin);

        // Verify that the admin's name matches the expected value.
        $this->assertSame('Palash', $admin->getName());

        // Verify that the admin's email matches the expected value.
        $this->assertSame('palash@example.com', $admin->getEmail());

        // Verify that the admin's ID matches the expected value.
        $this->assertSame(1, $admin->getId());
    }


    /**
     * Verify that an Admin entity can be created without optional fields.
     *
     * Optional properties should default to null when not provided.
     *
     * @return void
     */
    #[Test]
    public function it_can_create_admin_without_optional_fields(): void
    {
        // Create an Admin entity by providing only the required properties.
        $admin = new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com'
        );

        // Verify that the admin ID is null.
        $this->assertNull($admin->getId());

        // Verify that the password hash defaults to null.
        $this->assertNull($admin->getPasswordHash());

        // Verify that the phone number defaults to null.
        $this->assertNull($admin->getPhone());

        // Verify that the username defaults to null.
        $this->assertNull($admin->getUsername());

        // Verify that the picture path defaults to null.
        $this->assertNull($admin->getPicture());
    }


    /**
     * Verify that the Admin entity uses the expected default type and status.
     *
     * @return void
     */
    #[Test]
    public function it_uses_default_admin_type_and_status(): void
    {
        // Create an Admin entity without explicitly providing type and status.
        $admin = new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com'
        );

        // Verify that the default admin type is REGULAR_ADMIN.
        $this->assertSame(
            AdminType::REGULAR_ADMIN,
            $admin->getType()
        );

        // Verify that the default admin status is PENDING.
        $this->assertSame(
            AdminStatus::PENDING,
            $admin->getStatus()
        );
    }


    /* =========================================================
       DOMAIN VALIDATION TESTS
       ========================================================= */


    /**
     * Verify that the Admin entity rejects an invalid ID.
     *
     * An ID of zero violates the positive ID domain rule.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_invalid_id(): void
    {
        // Expect a DomainException when the provided ID is invalid.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with an invalid ID.
        new Admin(
            id: 0,
            name: 'Palash',
            email: 'palash@example.com'
        );
    }


    /**
     * Verify that the Admin entity rejects an empty name.
     *
     * Whitespace-only names are considered empty after normalization.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_empty_name(): void
    {
        // Expect a DomainException when the name is empty after trimming.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with a whitespace-only name.
        new Admin(
            id: null,
            name: '   ',
            email: 'palash@example.com'
        );
    }


    /**
     * Verify that the Admin entity rejects an invalid email address.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_invalid_email(): void
    {
        // Expect a DomainException when the email format is invalid.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with an invalid email address.
        new Admin(
            id: null,
            name: 'Palash',
            email: 'invalid-email'
        );
    }


    /**
     * Verify that the Admin entity rejects an empty password hash.
     *
     * A null password hash is allowed, but a whitespace-only value is not.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_empty_password_hash(): void
    {
        // Expect a DomainException when the password hash is empty.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with a whitespace-only password hash.
        new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com',
            passwordHash: '   '
        );
    }


    /**
     * Verify that the Admin entity rejects an invalid phone number.
     *
     * Alphabetic characters are not permitted by the configured phone format.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_invalid_phone(): void
    {
        // Expect a DomainException when the phone format is invalid.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with an invalid phone number.
        new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com',
            phone: 'abc123'
        );
    }


    /**
     * Verify that the Admin entity rejects an empty username.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_empty_username(): void
    {
        // Expect a DomainException when the provided username is empty.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with a whitespace-only username.
        new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com',
            username: '   '
        );
    }


    /**
     * Verify that the Admin entity rejects an empty picture path.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_empty_picture_path(): void
    {
        // Expect a DomainException when the picture path is empty.
        $this->expectException(DomainException::class);

        // Attempt to create an Admin entity with a whitespace-only picture path.
        new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com',
            picture: '   '
        );
    }


    /* =========================================================
       ADMIN STATUS TRANSITION TESTS
       ========================================================= */


    /**
     * Verify that a pending admin can be changed to active.
     *
     * @return void
     */
    #[Test]
    public function it_can_change_pending_admin_to_active(): void
    {
        // Create an Admin entity with PENDING status.
        $admin = new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com',
            type: AdminType::REGULAR_ADMIN,
            status: AdminStatus::PENDING
        );

        // Request a status transition from PENDING to ACTIVE.
        $admin->changeStatus(AdminStatus::ACTIVE);

        // Verify that the admin's status has changed to ACTIVE.
        $this->assertSame(
            AdminStatus::ACTIVE,
            $admin->getStatus()
        );
    }


    /**
     * Verify that an active admin can be changed to inactive.
     *
     * @return void
     */
    #[Test]
    public function it_can_change_active_admin_to_inactive(): void
    {
        // Create an Admin entity with ACTIVE status.
        $admin = $this->createAdmin();

        // Request a status transition from ACTIVE to INACTIVE.
        $admin->changeStatus(AdminStatus::INACTIVE);

        // Verify that the admin's status has changed to INACTIVE.
        $this->assertSame(
            AdminStatus::INACTIVE,
            $admin->getStatus()
        );
    }


    /**
     * Verify that an inactive admin can be changed to active.
     *
     * @return void
     */
    #[Test]
    public function it_can_change_inactive_admin_to_active(): void
    {
        // Create an Admin entity with INACTIVE status.
        $admin = new Admin(
            id: null,
            name: 'Palash',
            email: 'palash@example.com',
            status: AdminStatus::INACTIVE
        );

        // Request a status transition from INACTIVE to ACTIVE.
        $admin->changeStatus(AdminStatus::ACTIVE);

        // Verify that the admin's status has changed to ACTIVE.
        $this->assertSame(
            AdminStatus::ACTIVE,
            $admin->getStatus()
        );
    }


    /**
     * Verify that changing to the current status does not cause an error.
     *
     * If the requested status is already the current status,
     * the entity should remain unchanged.
     *
     * @return void
     */
    #[Test]
    public function it_does_nothing_when_status_is_unchanged(): void
    {
        // Create an Admin entity that already has ACTIVE status.
        $admin = $this->createAdmin();

        // Request the same status that the admin already has.
        $admin->changeStatus(AdminStatus::ACTIVE);

        // Verify that the admin's status remains ACTIVE.
        $this->assertSame(
            AdminStatus::ACTIVE,
            $admin->getStatus()
        );
    }


    /**
     * Verify that the Admin entity rejects an invalid status transition.
     *
     * The transition rules defined in AdminStatus determine
     * whether the requested status change is permitted.
     *
     * @return void
     */
    #[Test]
    public function it_rejects_invalid_status_transition(): void
    {
        // Create an Admin entity with ACTIVE status.
        $admin = $this->createAdmin();

        // Expect a DomainException for an invalid status transition.
        $this->expectException(DomainException::class);

        // Attempt an invalid transition from ACTIVE to PENDING.
        $admin->changeStatus(AdminStatus::PENDING);
    }
}
