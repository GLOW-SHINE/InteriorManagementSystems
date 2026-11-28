<?php

// Define the namespace for the Admin module's Domain Repository layer.
namespace App\Modules\Admin\Domain\Repositories;

// Import the Admin Domain Entity.
use App\Modules\Admin\Domain\Entities\Admin;

/**
 * AdminRepositoryInterface 
 *
 * Defines the contract for persisting and retrieving Admin domain entities 
 *
 * This interface belongs to the Domain layer and does not depend on
 * any database technology or persistence implementation.
 *
 * Infrastructure layer implementations are responsible for fulfilling
 * these repository operations, such as using Eloquent, Doctrine, or any other persistence mechanism.
 */
interface AdminRepositoryInterface
{
    /**
     * Persist a new Admin entity.
     *
     * @param Admin $admin The Admin domain entity to be persisted.
     * @return Admin The persisted Admin entity.
     */
    public function create(Admin $admin): Admin;

    /**
     * Retrieve an Admin entity by its unique identifier.
     *
     * @param int $id The unique identifier of the Admin.
     * @return Admin|null Returns the Admin entity if found, otherwise null.
     */
    public function findById(int $id): ?Admin;

    /**
     * Retrieve an Admin entity by its email address.
     *
     * @param string $email The email address used to identify the Admin.
     * @return Admin|null Returns the Admin entity if found, otherwise null.
     */
    public function findByEmail(string $email): ?Admin;

    /**
     * Update an existing Admin entity.
     *
     * @param Admin $admin The Admin domain entity containing updated data.
     * @return Admin The updated Admin entity.
     */
    public function update(Admin $admin): Admin;

    /**
     * Update the profile picture of an Admin.
     *
     * @param int $id The unique identifier of the Admin.
     * @param string $picture The path or reference to the new picture.
     * @return bool Returns true if the picture update succeeds, otherwise false.
     */
    public function updatePicture(int $id, string $picture): bool;

    /**
     * Delete an Admin record by its unique identifier.
     *
     * @param int $id The unique identifier of the Admin.
     * @return bool Returns true if the deletion succeeds, otherwise false.
     */
    public function delete(int $id): bool;
}
