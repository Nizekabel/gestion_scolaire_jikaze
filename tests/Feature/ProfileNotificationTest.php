<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\RoleNotification;
use App\UserRole;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProfileNotificationTest extends CahierCotesTestCase
{
    public function test_staff_roles_can_access_their_profile_and_notifications(): void
    {
        foreach ([
            UserRole::Administrator,
            UserRole::Prefect,
            UserRole::Secretary,
            UserRole::Accountant,
            UserRole::Teacher,
        ] as $role) {
            $user = User::factory()->create([
                'role' => $role,
            ]);

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee('Mon profil')
                ->assertSee($role->label());

            $this->actingAs($user)
                ->get(route('notifications.index'))
                ->assertOk()
                ->assertSee('Mes notifications');
        }
    }

    public function test_student_cannot_access_staff_profile_or_notifications(): void
    {
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $this->actingAs($student)
            ->get(route('profile.edit'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('notifications.index'))
            ->assertForbidden();
    }

    public function test_profile_update_cannot_change_role_or_permissions(): void
    {
        $teacher = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);

        $this->actingAs($teacher)
            ->put(route('profile.update'), [
                'name' => 'Enseignant modifié',
                'username' => 'teacher-modified',
                'email' => 'teacher-modified@example.test',
            ])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame(UserRole::Teacher, $teacher->fresh()->role);
    }

    public function test_staff_user_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);

        $this->actingAs($user)
            ->put(route('profile.avatar.update'), [
                'avatar' => UploadedFile::fake()->image('profil.jpg', 400, 400),
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('success');

        $avatarPath = $user->fresh()->avatar_path;
        $this->assertNotNull($avatarPath);
        Storage::disk('public')->assertExists($avatarPath);
    }

    public function test_student_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');
        $student = User::factory()->create([
            'role' => UserRole::Student,
        ]);

        $this->actingAs($student)
            ->put(route('eleve.avatar.update'), [
                'avatar' => UploadedFile::fake()->image('eleve.png', 300, 300),
            ])
            ->assertRedirect(route('eleve.profile'))
            ->assertSessionHas('success');

        $avatarPath = $student->fresh()->avatar_path;
        $this->assertNotNull($avatarPath);
        Storage::disk('public')->assertExists($avatarPath);
    }

    public function test_profile_photo_must_be_a_supported_image(): void
    {
        Storage::fake('public');
        $user = User::factory()->create([
            'role' => UserRole::Teacher,
        ]);

        $this->actingAs($user)
            ->from(route('profile.edit'))
            ->put(route('profile.avatar.update'), [
                'avatar' => UploadedFile::fake()->create('profil.txt', 100, 'text/plain'),
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors('avatar');

        $this->assertNull($user->fresh()->avatar_path);
    }

    public function test_notifications_are_isolated_to_the_authenticated_user(): void
    {
        $first = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);
        $second = User::factory()->create([
            'role' => UserRole::Secretary,
        ]);

        $first->notify(new RoleNotification(
            'Test personnel',
            'Notification réservée au premier utilisateur.',
            'info',
            route('notifications.index')
        ));

        $this->actingAs($first)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertSee('Notification réservée au premier utilisateur.');

        $this->actingAs($second)
            ->get(route('notifications.index'))
            ->assertOk()
            ->assertDontSee('Notification réservée au premier utilisateur.');
    }
}
