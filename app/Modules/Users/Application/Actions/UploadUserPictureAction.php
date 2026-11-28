<?php

namespace App\Modules\Users\Application\Actions;
use App\Modules\Users\Domain\Repositories\UserRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class UploadUserPictureAction
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function execute(int $userId, UploadedFile $file): string
    {
        // Validate the file type and size
        if (!in_array($file->getClientOriginalExtension(), ['jpg', 'jpeg', 'png'])) {
            throw new RuntimeException('Invalid file type. Only JPG, JPEG, and PNG are allowed.');
        }

        if ($file->getSize() > 2 * 1024 * 1024) { // 2MB limit
            throw new RuntimeException('File size exceeds the maximum limit of 2MB.');
        }

        // Store the file in the designated storage location
        $path = $file->store('user_pictures', 'public');

        // Update the user's picture path in the repository
        $this->userRepository->updatePicture($userId, $path);

        return $path;
    }
}